<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SalesController extends Controller
{
    public function index()
    {
        return view('sales.search');
    }

    public function print(Request $request)
    {
        $invoiceNo = trim((string) $request->input('invoice_no', ''));

        if ($invoiceNo === '') {
            return response('Invoice number is required.', 400);
        }

        $hspCode = $request->session()->get('hsp_code');
        if (empty($hspCode)) {
            $hspCode = '002';
            Log::warning('hsp_code not found in session; falling back to 002 for print', ['invoice' => $invoiceNo]);
        }

        try {
            $sql = "SELECT h.hsp_code,
                           h.hsp_desc,
                           a.sal_cd,
                           a.sal_date,
                           a.cus_cd,
                           a.ntn,
                           a.fbrgnv,
                           a.strn,
                           a.name,
                           a.nic,
                           h2.add1 h2_add1,
                           h2.cellno h2_cellno,
                           h2.comp h2_comp,
                           h2.prov,
                           b.itemid,
                           b.itemname,
                           b.uom,
                           b.hs_code,
                           a.cus_type,
                           SUM(b.qty) total_qty,
                           MAX(b.rate) max_rate,
                           SUM(b.bamount) total_amt,
                           SUM(b.tax) tax,
                           SUM(b.atax) total_atax,
                           SUM(b.ttax) total_tax,
                           SUM(b.aftertax) total_aftertax
                    FROM Sal_mst3 a,
                         Sal_dtl3 b,
                         hospital h,
                         hospital2 h2
                    WHERE a.hsp_code = b.hsp_code
                      AND a.sal_cd = b.sald_cd
                      AND a.sal_cd = :sal_cd
                      AND a.hsp_code = :hsp_code
                      AND b.hsp_code = :hsp_code
                      AND a.hsp_code = h.hsp_code
                      AND h2.hsp_code = h.hsp_code
                    GROUP BY
                        h.hsp_code,
                        h.hsp_desc,
                        a.sal_cd,
                        a.sal_date,
                        a.cus_cd,
                        a.ntn,
                        a.strn,
                        a.name,
                        a.cus_type,
                        a.nic,
                        b.itemid,
                        b.itemname,
                        a.fbrgnv,
                        b.hs_code,
                        b.uom,
                        h2.prov,
                        h2.add1,
                        h2.cellno,
                        h2.comp";

            $invoiceCandidates = array_values(array_unique([
                $invoiceNo,
                str_replace('-', '', $invoiceNo),
            ]));

            $results = [];
            foreach ($invoiceCandidates as $candidate) {
                $results = DB::connection('oracle')->select($sql, [
                    'sal_cd' => $candidate,
                    'hsp_code' => $hspCode,
                ]);

                if (!empty($results)) {
                    break;
                }
            }

            if (empty($results)) {
                return view('sales.print_new', [
                    'saleMaster' => [
                        'sal_cd' => $invoiceNo,
                        'fbr_inv' => null,
                    ],
                    'saleDetails' => [],
                    'printError' => 'Invoice not found for: ' . $invoiceNo,
                ]);
            }

            // Extract master data from first row (same across all rows)
            $firstRow = (array) $results[0];
            $saleMaster = [
                'hsp_code' => $firstRow['hsp_code'] ?? $firstRow['HSP_CODE'] ?? null,
                'hsp_desc' => $firstRow['hsp_desc'] ?? $firstRow['HSP_DESC'] ?? null,
                'sal_cd' => $firstRow['sal_cd'] ?? $firstRow['SAL_CD'] ?? null,
                'sal_date' => $firstRow['sal_date'] ?? $firstRow['SAL_DATE'] ?? null,
                'cus_cd' => $firstRow['cus_cd'] ?? $firstRow['CUS_CD'] ?? null,
                'ntn' => $firstRow['ntn'] ?? $firstRow['NTN'] ?? null,
                'strn' => $firstRow['strn'] ?? $firstRow['STRN'] ?? null,
                'name' => $firstRow['name'] ?? $firstRow['NAME'] ?? null,
                'nic' => $firstRow['nic'] ?? $firstRow['NIC'] ?? null,
                'cus_type' => $firstRow['cus_type'] ?? $firstRow['CUS_TYPE'] ?? null,
                'prov' => $firstRow['prov'] ?? $firstRow['PROV'] ?? null,
                'h2_add1' => $firstRow['h2_add1'] ?? $firstRow['H2_ADD1'] ?? null,
                'h2_cellno' => $firstRow['h2_cellno'] ?? $firstRow['H2_CELLNO'] ?? null,
                'h2_comp' => $firstRow['h2_comp'] ?? $firstRow['H2_COMP'] ?? null,
                'buy_add1' => $firstRow['h2_add1'] ?? $firstRow['H2_ADD1'] ?? null,
                'buy_cellno' => $firstRow['h2_cellno'] ?? $firstRow['H2_CELLNO'] ?? null,
                'buy_comp' => $firstRow['h2_comp'] ?? $firstRow['H2_COMP'] ?? null,
                'add1' => $firstRow['h2_add1'] ?? $firstRow['H2_ADD1'] ?? null,
                'cellno' => $firstRow['h2_cellno'] ?? $firstRow['H2_CELLNO'] ?? null,
                'cmp_desc' => $firstRow['h2_comp'] ?? $firstRow['H2_COMP'] ?? $firstRow['name'] ?? $firstRow['NAME'] ?? null,
                'buyerAddress' => $firstRow['h2_add1'] ?? $firstRow['H2_ADD1'] ?? null,
                'buyerProvince' => $firstRow['prov'] ?? $firstRow['PROV'] ?? null,
                'fbr_inv' => $firstRow['fbrgnv'] ?? $firstRow['FBRGnv'] ?? null,
            ];

            // Convert and aggregate detail rows by item ID and rate
            $rawDetails = array_map(function ($row) {
                $item = (array) $row;
                $itemId = $item['itemid'] ?? $item['ITEMID'] ?? null;
                $itemName = $item['itemname'] ?? $item['ITEMNAME'] ?? null;
                $uom = $item['uom'] ?? $item['UOM'] ?? null;
                $hsCode = $item['hs_code'] ?? $item['HS_CODE'] ?? null;

                return [
                    'itemid' => $itemId,
                    'itemname' => $itemName,
                    'prod_cd' => $itemId,
                    'prod_desc' => $itemName,
                    'hs_code' => $hsCode,
                    'uom' => $uom,
                    'uom2' => $uom,
                    'total_qty' => (float) ($item['total_qty'] ?? $item['TOTAL_QTY'] ?? 0),
                    'total_qty2' => (float) ($item['total_qty'] ?? $item['TOTAL_QTY'] ?? 0),
                    'max_rate' => (float) ($item['max_rate'] ?? $item['MAX_RATE'] ?? 0),
                    'max_price2' => (float) ($item['max_rate'] ?? $item['MAX_RATE'] ?? 0),
                    'total_amt' => (float) ($item['total_amt'] ?? $item['TOTAL_AMT'] ?? 0),
                    'total_amount2' => (float) ($item['total_amt'] ?? $item['TOTAL_AMT'] ?? 0),
                    'tax' => (float) ($item['tax'] ?? $item['TAX'] ?? 0),
                    'tax2' => (float) ($item['tax'] ?? $item['TAX'] ?? 0),
                    'total_tax' => (float) ($item['total_tax'] ?? $item['TOTAL_TAX'] ?? 0),
                    'total_tax2' => (float) ($item['total_tax'] ?? $item['TOTAL_TAX'] ?? 0),
                    'total_atax' => (float) ($item['total_atax'] ?? $item['TOTAL_ATAX'] ?? 0),
                    'total_atax2' => (float) ($item['total_atax'] ?? $item['TOTAL_ATAX'] ?? 0),
                    'total_aftertax' => (float) ($item['total_aftertax'] ?? $item['TOTAL_AFTERTAX'] ?? 0),
                    'total_aftertax2' => (float) ($item['total_aftertax'] ?? $item['TOTAL_AFTERTAX'] ?? 0),
                ];
            }, $results);

            $aggregatedDetails = [];
            foreach ($rawDetails as $detail) {
                $groupKey = (string) ($detail['itemid'] ?? '') . '|' . number_format((float) ($detail['max_rate'] ?? 0), 4, '.', '');

                if (!isset($aggregatedDetails[$groupKey])) {
                    $aggregatedDetails[$groupKey] = $detail;
                    continue;
                }

                foreach (['total_qty', 'total_qty2', 'total_amt', 'total_amount2', 'tax', 'tax2', 'total_tax', 'total_tax2', 'total_atax', 'total_atax2', 'total_aftertax', 'total_aftertax2'] as $field) {
                    $aggregatedDetails[$groupKey][$field] += $detail[$field];
                }
            }

            $saleDetails = array_values($aggregatedDetails);

            return view('sales.print_new', compact('saleMaster', 'saleDetails'));
        } catch (\Exception $e) {
            return view('sales.print_new', [
                'saleMaster' => [
                    'sal_cd' => $invoiceNo,
                    'fbr_inv' => null,
                ],
                'saleDetails' => [],
                'printError' => 'Database error: ' . $e->getMessage(),
            ]);
        }
    }

    public function search(Request $request)
    {
        $invoiceNo = trim((string) $request->input('invoice_no', ''));

        if ($invoiceNo === '') {
            return response()->json([
                'success' => false,
                'error' => 'Invoice number is required.',
            ], 400);
        }

        $hspCode = $request->session()->get('hsp_code');
        if (empty($hspCode)) {
            $hspCode = '002';
            Log::warning('hsp_code not found in session; falling back to 002 for search', ['invoice' => $invoiceNo]);
        }

        try {
            $sql = "SELECT h.hsp_code,
                           h.hsp_desc,
                           a.sal_cd,
                           a.sal_date,
                           a.cus_cd,
                           a.ntn,
                           a.strn,
                           a.name,
                           a.nic,
                           h2.add1 h2_add1,
                           h2.cellno h2_cellno,
                           h2.comp h2_comp,
                           h2.prov,
                           b.itemid,
                           b.itemname,
                           b.uom,
                           b.hs_code,
                           a.cus_type,
                           SUM(b.qty) total_qty,
                           MAX(b.rate) max_rate,
                           SUM(b.bamount) total_amt,
                           SUM(b.tax) tax,
                           SUM(b.atax) total_atax,
                           SUM(b.ttax) total_tax,
                           SUM(b.aftertax) total_aftertax
                    FROM Sal_mst3 a,
                         Sal_dtl3 b,
                         hospital h,
                         hospital2 h2
                    WHERE a.hsp_code = b.hsp_code
                      AND a.sal_cd = b.sald_cd
                      AND a.sal_cd = :sal_cd
                      AND a.hsp_code = :hsp_code
                      AND b.hsp_code = :hsp_code
                      AND a.hsp_code = h.hsp_code
                      AND h2.hsp_code = h.hsp_code
                    GROUP BY h.hsp_code, h.hsp_desc, a.sal_cd, a.sal_date,
                             a.cus_cd, a.ntn, a.strn, a.name, a.nic, a.cus_type,
                             b.itemid, b.itemname, b.uom, b.hs_code,
                             h2.add1, h2.cellno, h2.comp, h2.prov";

            $results = DB::connection('oracle')->select($sql, [
                'sal_cd' => $invoiceNo,
                'hsp_code' => $hspCode,
            ]);

            if (empty($results)) {
                return response()->json([
                    'success' => false,
                    'error' => 'Invoice not found.',
                ], 404);
            }

            $firstRow = (array) $results[0];
            $saleMaster = [
                'hsp_code' => $firstRow['hsp_code'] ?? $firstRow['HSP_CODE'] ?? null,
                'hsp_desc' => $firstRow['hsp_desc'] ?? $firstRow['HSP_DESC'] ?? null,
                'sal_cd' => $firstRow['sal_cd'] ?? $firstRow['SAL_CD'] ?? null,
                'sal_date' => $firstRow['sal_date'] ?? $firstRow['SAL_DATE'] ?? null,
                'cus_cd' => $firstRow['cus_cd'] ?? $firstRow['CUS_CD'] ?? null,
                'ntn' => $firstRow['ntn'] ?? $firstRow['NTN'] ?? null,
                'strn' => $firstRow['strn'] ?? $firstRow['STRN'] ?? null,
                'name' => $firstRow['name'] ?? $firstRow['NAME'] ?? null,
                'nic' => $firstRow['nic'] ?? $firstRow['NIC'] ?? null,
                'cus_type' => $firstRow['cus_type'] ?? $firstRow['CUS_TYPE'] ?? null,
                'h2_add1' => $firstRow['h2_add1'] ?? $firstRow['H2_ADD1'] ?? null,
                'h2_cellno' => $firstRow['h2_cellno'] ?? $firstRow['H2_CELLNO'] ?? null,
                'h2_comp' => $firstRow['h2_comp'] ?? $firstRow['H2_COMP'] ?? null,
                'cmp_desc' => $firstRow['h2_comp'] ?? $firstRow['H2_COMP'] ?? $firstRow['name'] ?? $firstRow['NAME'] ?? null,
                'prov' => $firstRow['prov'] ?? $firstRow['PROV'] ?? null,
            ];

            $saleDetails = array_map(function ($row) {
                $item = (array) $row;
                $itemId = $item['itemid'] ?? $item['ITEMID'] ?? null;
                $itemName = $item['itemname'] ?? $item['ITEMNAME'] ?? null;
                $uom = $item['uom'] ?? $item['UOM'] ?? null;

                return [
                    'itemid' => $itemId,
                    'itemname' => $itemName,
                    'prod_cd' => $itemId,
                    'prod_desc' => $itemName,
                    'hs_code' => $item['hs_code'] ?? $item['HS_CODE'] ?? null,
                    'uom' => $uom,
                    'uom2' => $uom,
                    'total_qty' => (float) ($item['total_qty'] ?? $item['TOTAL_QTY'] ?? 0),
                    'total_qty2' => (float) ($item['total_qty'] ?? $item['TOTAL_QTY'] ?? 0),
                    'max_rate' => (float) ($item['max_rate'] ?? $item['MAX_RATE'] ?? 0),
                    'max_price2' => (float) ($item['max_rate'] ?? $item['MAX_RATE'] ?? 0),
                    'total_amt' => (float) ($item['total_amt'] ?? $item['TOTAL_AMT'] ?? 0),
                    'total_amount2' => (float) ($item['total_amt'] ?? $item['TOTAL_AMT'] ?? 0),
                    'tax' => (float) ($item['tax'] ?? $item['TAX'] ?? 0),
                    'tax2' => (float) ($item['tax'] ?? $item['TAX'] ?? 0),
                    'total_tax' => (float) ($item['total_tax'] ?? $item['TOTAL_TAX'] ?? 0),
                    'total_tax2' => (float) ($item['total_tax'] ?? $item['TOTAL_TAX'] ?? 0),
                    'total_atax' => (float) ($item['total_atax'] ?? $item['TOTAL_ATAX'] ?? 0),
                    'total_atax2' => (float) ($item['total_atax'] ?? $item['TOTAL_ATAX'] ?? 0),
                    'total_aftertax' => (float) ($item['total_aftertax'] ?? $item['TOTAL_AFTERTAX'] ?? 0),
                    'total_aftertax2' => (float) ($item['total_aftertax'] ?? $item['TOTAL_AFTERTAX'] ?? 0),
                ];
            }, $results);

            return response()->json([
                'success' => true,
                'data' => [
                    'saleMaster' => $saleMaster,
                    'saleDetails' => $saleDetails,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Database error: ' . $e->getMessage(),
            ], 500);
        }
    }

    /* FBR posting functionality removed. The application is print-only.

    public function postToFBR($inv_no, ?string $traceId = null)
    {
        $traceId = $traceId ?: ('fbr_' . str_replace('.', '', uniqid('', true)));
        Log::info('FBR POST start', [
            'trace_id' => $traceId,
            'invoice_no' => $inv_no,
        ]);

        // Use session hsp_code (fallback to '002')
        $hspCode = session('hsp_code');
        if (empty($hspCode)) {
            $hspCode = '002';
            Log::warning('hsp_code not found in session; falling back to 002 for postToFBR', ['invoice' => $inv_no]);
        }

        // Validate STRN before sending to FBR
        $checkResult = DB::connection('oracle')->select(
            "SELECT STRN FROM Sal_mst3 WHERE hsp_code = :hsp_code AND sal_cd = :inv_no",
            ['hsp_code' => $hspCode, 'inv_no' => $inv_no]
        );

        if (empty($checkResult)) {
            return response()->json([
                'success' => false,
                'error' => 'Invoice not found in SAL_MST3.',
            ], 404);
        }

        $strn = trim((string) ($checkResult[0]->strn ?? $checkResult[0]->STRN ?? ''));
        if ($strn == '') {
            Log::warning('FBR POST blocked due to missing STRN', [
                'trace_id' => $traceId,
                'invoice_no' => $inv_no,
            ]);

            return response()->json([
                'success' => false,
                'error' => 'This invoice was not posted because STRN is null.',
                'notPosted' => true,
            ], 400);
        }

        // Get invoice data with the updated query
        $sql = "SELECT h.hsp_code,
                       h.hsp_desc,
                       a.sal_cd,
                       a.sal_date,
                       a.cus_cd,
                       a.ntn,
                       a.strn,
                       a.name,
                       a.nic,
                       h2.add1 h2_add1,
                       h2.cellno h2_cellno,
                       h2.comp h2_comp,
                       h2.prov,
                       b.itemid,
                       b.itemname,
                       b.uom,
                       b.hs_code,
                       a.cus_type,
                       SUM(b.qty) total_qty,
                       MAX(b.rate) max_rate,
                       SUM(b.bamount) total_amt,
                       SUM(b.tax) tax,
                       SUM(b.atax) total_atax,
                       SUM(b.ttax) total_tax,
                       SUM(b.aftertax) total_aftertax
                FROM Sal_mst3 a,
                     Sal_dtl3 b,
                     hospital h,
                     hospital2 h2
                WHERE a.hsp_code = b.hsp_code
                  AND a.sal_cd = b.sald_cd
                  AND a.sal_cd = :sal_cd
                  AND a.hsp_code = :hsp_code
                  AND b.hsp_code = :hsp_code
                  AND a.hsp_code = h.hsp_code
                  AND h2.hsp_code = h.hsp_code
                GROUP BY h.hsp_code, h.hsp_desc, a.sal_cd, a.sal_date,
                         a.cus_cd, a.ntn, a.strn, a.name, a.nic, a.cus_type,
                         b.itemid, b.itemname, b.uom, b.hs_code,
                         h2.add1, h2.cellno, h2.comp, h2.prov";

        $results = DB::connection('oracle')->select($sql, [
            'sal_cd' => $inv_no,
            'hsp_code' => $hspCode,
        ]);

        Log::info('FBR POST invoice rows fetched', [
            'trace_id' => $traceId,
            'invoice_no' => $inv_no,
            'row_count' => count($results),
        ]);

        if (empty($results)) {
            Log::warning('FBR POST invoice not found', [
                'trace_id' => $traceId,
                'invoice_no' => $inv_no,
            ]);
            return response()->json(['error' => 'Invoice not found'], 404);
        }

        // Convert to arrays
        $rows = array_map(function ($row) {
            return (array) $row;
        }, $results);

        $header = $rows[0];

        $getValue = function (array $data, string $key, $default = null) {
            return $data[$key] ?? $data[strtoupper($key)] ?? $default;
        };
        $buyerNTNFirst7 = '0000000';
        // Prefer NTN; if empty then fallback to NIC, then take first 7 chars
        $buyerNTN = trim((string) $getValue($header, 'ntn', ''));
        if ($buyerNTN === '') {
            $buyerNTN = trim((string) $getValue($header, 'nic', ''));
            $buyerNTNFirst7 = $buyerNTN;
        } else {
            $buyerNTNFirst7 = substr($buyerNTN, 0, 7);
        }
        if ($buyerNTN === '') {
            $buyerNTN = '0000000';
        }


        // Check buyer registration status with FBR - inline
        $buyerRegistrationType = 'Unregistered';
        try {
            $regResponse = Http::withBody(
                json_encode(['Registration_No' => $buyerNTNFirst7]),
                'application/json'
            )
                ->withToken('b246a3b6-abfa-35a6-bed1-a0d74c42af63')
                ->post('https://gw.fbr.gov.pk/dist/v1/Get_Reg_Type', [
                    'Registration_No' => $buyerNTNFirst7
                ]);

            if ($regResponse->successful()) {
                $regData = $regResponse->json();
                if (isset($regData['REGISTRATION_TYPE'])) {
                    $buyerRegistrationType = $regData['REGISTRATION_TYPE'];
                }
            }
        } catch (\Exception $e) {
            Log::warning('FBR registration check failed: ' . $e->getMessage());
        }

        // Build FBR JSON payload
        $invoiceDateRaw = $getValue($header, 'sal_date', date('Y-m-d'));
        $invoiceDate = date('Y-m-d', strtotime((string) $invoiceDateRaw));
        if ($invoiceDate === '1970-01-01') {
            $invoiceDate = date('Y-m-d');
        }

        // Check if invoiceDate is greater than current date, replace with current date if so
        $currentDate = date('Y-m-d');
        if ($invoiceDate > $currentDate) {
            $invoiceDate = $currentDate;
        }

        $payload = [
            'invoiceType' => 'Sale Invoice',
            'invoiceDate' => $invoiceDate,
            'sellerNTNCNIC' => '4220109087361',
            'sellerBusinessName' => 'MUHAMMAD SALIM',
            // 'sellerNTNCNIC' => '4230111113151',
            // 'sellerBusinessName' => 'RASHID RAFI',
            'sellerProvince' => 'Sindh',
            'sellerAddress' => 'Karachi Pakistan',
            'buyerNTNCNIC' => $buyerNTNFirst7,

            'buyerBusinessName' => (string) $getValue($header, 'h2_comp', $getValue($header, 'name', '')),
            'buyerProvince' => (string) $getValue($header, 'prov', 'Sindh'),
            'buyerAddress' => (string) $getValue($header, 'h2_add1', 'Sindh'),
            'invoiceRefNo' => (string) $getValue($header, 'sal_cd', $inv_no),
            'scenarioId' => ($buyerRegistrationType === 'Registered') ? 'SN001' : 'SN002',
            'buyerRegistrationType' => $buyerRegistrationType,
            'items' => []
        ];

        // Add line items (merge rows having the same itemid and rate)
        $aggregatedItems = [];
        foreach ($rows as $item) {
            $itemId = (string) $getValue($item, 'itemid', '');
            $saleRate = (float) $getValue($item, 'max_rate', 0);
            $groupKey = $itemId . '|' . number_format($saleRate, 4, '.', '');

            $valueExSt = (float) $getValue($item, 'total_amt', 0);
            $salesTax = (float) $getValue($item, 'tax', 0);
            $extraTax = (float) $getValue($item, 'total_atax', 0);
            $totalTax = (float) $getValue($item, 'total_tax', 0);
            $furtherTax = max(0, $totalTax - $salesTax - $extraTax);
            $quantity = (float) $getValue($item, 'total_qty', 0);
            $totalValues = (float) $getValue($item, 'total_aftertax', 0);

            if (!isset($aggregatedItems[$groupKey])) {
                $aggregatedItems[$groupKey] = [
                    'hsCode' => (string) $getValue($item, 'hs_code', ''),
                    'productDescription' => (string) $getValue($item, 'itemname', ''),
                    'rateRaw' => $saleRate,
                    'uoM' => (string) $getValue($item, 'uom', 'KG'),
                    'quantityRaw' => 0.0,
                    'totalValuesRaw' => 0.0,
                    'valueSalesExcludingSTRaw' => 0.0,
                    'fixedNotifiedValueOrRetailPriceRaw' => 0.0,
                    'salesTaxApplicableRaw' => 0.0,
                    'salesTaxWithheldAtSourceRaw' => 0.0,
                    'extraTaxRaw' => 0.0,
                    'furtherTaxRaw' => 0.0,
                    'sroScheduleNo' => '',
                    'fedPayable' => '0.00',
                    'discount' => '0.00',
                    'saleType' => 'Goods at standard rate (default)',
                    'sroItemSerialNo' => ''
                ];
            }

            $aggregatedItems[$groupKey]['quantityRaw'] += $quantity;
            $aggregatedItems[$groupKey]['totalValuesRaw'] += $totalValues;
            $aggregatedItems[$groupKey]['valueSalesExcludingSTRaw'] += $valueExSt;
            $aggregatedItems[$groupKey]['salesTaxApplicableRaw'] += $salesTax;
            $aggregatedItems[$groupKey]['salesTaxWithheldAtSourceRaw'] += 0;
            $aggregatedItems[$groupKey]['fixedNotifiedValueOrRetailPriceRaw'] += 0;
            $aggregatedItems[$groupKey]['extraTaxRaw'] += $extraTax;
            $aggregatedItems[$groupKey]['furtherTaxRaw'] += $furtherTax;
        }

        foreach ($aggregatedItems as $aggregatedItem) {
            $ratePercent = $aggregatedItem['valueSalesExcludingSTRaw'] > 0
                ? round(($aggregatedItem['salesTaxApplicableRaw'] / $aggregatedItem['valueSalesExcludingSTRaw']) * 100, 2)
                : 0;

            $payload['items'][] = [
                'hsCode' => $aggregatedItem['hsCode'],
                'productDescription' => $aggregatedItem['productDescription'],
                'rate' => number_format($ratePercent, 2, '.', '') . '%',
                'uoM' => $aggregatedItem['uoM'],
                'quantity' => number_format($aggregatedItem['quantityRaw'], 2, '.', ''),
                'totalValues' => number_format($aggregatedItem['totalValuesRaw'], 2, '.', ''),
                'valueSalesExcludingST' => number_format($aggregatedItem['valueSalesExcludingSTRaw'], 2, '.', ''),
                'fixedNotifiedValueOrRetailPrice' => number_format($aggregatedItem['fixedNotifiedValueOrRetailPriceRaw'], 2, '.', ''),
                'salesTaxApplicable' => number_format($aggregatedItem['salesTaxApplicableRaw'], 2, '.', ''),
                'salesTaxWithheldAtSource' => number_format($aggregatedItem['salesTaxWithheldAtSourceRaw'], 2, '.', ''),
                'extraTax' => number_format($aggregatedItem['extraTaxRaw'], 2, '.', ''),
                'furtherTax' => number_format($aggregatedItem['furtherTaxRaw'], 2, '.', ''),
                'sroScheduleNo' => $aggregatedItem['sroScheduleNo'],
                'fedPayable' => $aggregatedItem['fedPayable'],
                'discount' => $aggregatedItem['discount'],
                'saleType' => $aggregatedItem['saleType'],
                'sroItemSerialNo' => $aggregatedItem['sroItemSerialNo']
            ];
        }



        // Send to FBR API
        try {
            // $response = \Illuminate\Support\Facades\Http::withHeaders([
            //     'Content-Type' => 'application/json',
            //     'Accept' => 'application/json',
            //     'Accept-Encoding' => 'gzip',
            // ])
            //     // ->withToken('7c74a048-fb66-39e1-831e-b3b2ac6b6903')
            //     // ->withToken('1da2876d-78a5-3610-b514-bb1273be184e')
            //     // ->withToken('7c74a048-fb66-39e1-831e-b3b2ac6b6903')
            //     // ->withToken('d9d7007d-12d9-383d-8f16-cdeb7a6c56d0')
            //     ->withToken('b246a3b6-abfa-35a6-bed1-a0d74c42af63')
            //     ->post(
            //         'https://gw.fbr.gov.pk/di_data/v1/di/postinvoicedata_sb',
            //         // 'https://gw.fbr.gov.pk/di_data/v1/di/validateinvoicedata_sb',
            //         $payload
            //     );

            // $response = Http::asJson()
            //     ->withToken('b246a3b6-abfa-35a6-bed1-a0d74c42af63')
            //     ->withHeaders([
            //         'Accept' => 'application/json'
            //     ])
            //     ->post(
            //         'https://gw.fbr.gov.pk/di_data/v1/di/postinvoicedata_sb',
            //         $payload
            //     );

            // Log::info('FBR POST response received', [
            //     'trace_id' => $traceId,
            //     'invoice_no' => $inv_no,
            //     'http_status' => $response->status(),
            //     'successful' => $response->successful(),
            //     'response_body' => mb_substr((string) $response->body(), 0, 3000),
            // ]);
            // $responseData =  $response->body();
            // return response()->json(
            //     $responseData,
            //     400
            // );


            $curl = curl_init();

            curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://gw.fbr.gov.pk/di_data/v1/di/postinvoicedata_sb',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => json_encode($payload),
                CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json',
                    'Accept-Encoding: gzip',
                    'Authorization: Bearer b246a3b6-abfa-35a6-bed1-a0d74c42af63'
                ),
            ));

            $response = curl_exec($curl);

            curl_close($curl);
            // echo $response;

            // Get HTTP status code
            $statusCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

            // Optional: check curl error
            $curlError = curl_error($curl);

            curl_close($curl);

            $responseBody = $response;

            // First decode
            $responseData = json_decode($responseBody, true);

            // If still string (double encoded), decode again
            if (is_string($responseData)) {
                $responseData = json_decode($responseData, true);
            }

            // $responseData =  $response->body();
            // return response()->json([
            //     "res" => $response],
            //     400
            // );
            Log::info('FBR POST cURL response received', [
                'trace_id' => $traceId,
                'invoice_no' => $inv_no,
                'response_body' => mb_substr((string) $response, 0, 3000),
            ]);

            if ($statusCode == 200) {
                // $responseData = $response->json();
                $validationResponse = $responseData['validationResponse'] ?? [];
                if (($validationResponse['statusCode'] ?? null) != '00') {
                    return response()->json([
                        'success' => false,
                        'status' => $statusCode,
                        'response' => $responseData,
                        'body' => $responseBody,
                        'payload' => $payload
                    ], 400);
                }
                // Check if invoice number exists in response
                if (isset($responseData['invoiceNumber']) || isset($responseData['INVOICENUMBER'])) {
                    $fbr_invoice_number = $responseData['invoiceNumber'] ?? $responseData['INVOICENUMBER'];

                    // Update SALES_MST table with FBR invoice number and delivery date
                    $deliveryDate = now()->format('m/d/Y g:i:s A');
                    DB::connection('oracle')->statement(
                        "UPDATE Sal_mst3 SET pr = :fbr_invno, sal_delv_dt = TO_DATE(:sal_delv_dt, 'MM/DD/YYYY HH:MI:SS AM') WHERE hsp_code = :hsp_code AND sal_cd = :inv_no",
                        ['fbr_invno' => $fbr_invoice_number, 'sal_delv_dt' => $deliveryDate, 'hsp_code' => $hspCode, 'inv_no' => $inv_no]
                    );

                    Log::info('FBR POST database updated', [
                        'trace_id' => $traceId,
                        'invoice_no' => $inv_no,
                        'fbr_invoice_number' => $fbr_invoice_number,
                        'sal_delv_dt' => $deliveryDate,
                    ]);
                }
            }

            return response()->json([
                'success' => true,
                'status' => $statusCode,
                'response' => $responseData,
                'body' => $responseBody,
                'payload' => $payload,
                'alreadyPosted' => false
            ]);
        } catch (\Exception $e) {
            Log::error('FBR POST exception', [
                'trace_id' => $traceId,
                'invoice_no' => $inv_no,
                'error' => $e->getMessage(),
            ]);
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'payload' => $payload
            ], 500);
        }
    */
}
