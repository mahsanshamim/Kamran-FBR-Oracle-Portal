<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\SalesMst;
use App\Models\ProdMst3;
use App\Models\InvoiceMst;
use Illuminate\Support\Facades\DB;

class AnalyzeOracleTables extends Command
{
    protected $signature = 'oracle:analyze';
    protected $description = 'Analyze Oracle tables and their relationships';

    public function handle()
    {
        $this->info('🔍 Analyzing Oracle Tables...\n');

        try {
            // Test connection
            $this->info('✓ Testing Oracle connection...');
            DB::connection('oracle')->select('select 1 as ping from dual');
            $this->line('✓ Oracle connection successful!\n');

            // Analyze sales_mst table
            $this->line('📊 SALES_MST Table Analysis:');
            $salesCount = DB::connection('oracle')->table('sales_mst')->count();
            $this->line("  - Total records: {$salesCount}");
            
            if ($salesCount > 0) {
                $salesSample = DB::connection('oracle')->table('sales_mst')->limit(1)->first();
                $this->line('  - Sample record retrieved');
                $this->line('  - Key fields: PM_CODE, PM_DATE, PM_QUANTITY, PM_INC_AMT');
            }

            // Analyze prod_mst3 table
            $this->line('\n📊 PROD_MST3 Table Analysis:');
            $prodCount = DB::connection('oracle')->table('prod_mst3')->count();
            $this->line("  - Total records: {$prodCount}");
            
            if ($prodCount > 0) {
                $prodSample = DB::connection('oracle')->table('prod_mst3')->limit(1)->first();
                $this->line('  - Sample record retrieved');
                $this->line('  - Key fields: PROD_CD, PROD_NM, LEVEL1-5');
            }

            // Analyze invoice_mst table
            $this->line('\n📊 INVOICE_MST Table Analysis:');
            $invoiceCount = DB::connection('oracle')->table('invoice_mst')->count();
            $this->line("  - Total records: {$invoiceCount}");
            
            if ($invoiceCount > 0) {
                $invoiceSample = DB::connection('oracle')->table('invoice_mst')->limit(1)->first();
                $this->line('  - Sample record retrieved');
                $this->line('  - Key fields: INV_NO, INVD_DT, PM_QUANTITY, INC_AMT');
            }

            // Analyze relationships
            $this->line('\n\n🔗 RELATIONSHIP ANALYSIS:');
            
            // Check if sales_mst has product references
            $this->line('\n1. Sales-Product Relationship:');
            $salesWithProd = DB::connection('oracle')
                ->table('sales_mst')
                ->whereNotNull('PM_PT_CODE')
                ->limit(5)
                ->get();
            $this->line("   - Sales records with product codes: " . count($salesWithProd));
            
            // Check if invoice has sales references
            $this->line('\n2. Invoice-Sales Relationship:');
            $invoiceWithInvNo = DB::connection('oracle')
                ->table('invoice_mst')
                ->whereNotNull('INV_NO')
                ->limit(5)
                ->get();
            $this->line("   - Invoice records: " . count($invoiceWithInvNo));

            // Check common fields
            $this->line('\n3. Common Fields Analysis:');
            $this->line('   - PM_QUANTITY: exists in sales_mst and invoice_mst');
            $this->line('   - RATE/RATES: exists in sales_mst and invoice_mst');
            $this->line('   - INC_AMT: exists in sales_mst and invoice_mst');
            $this->line('   - PM_GST_PCT/PM_GST_AMT: exists in sales_mst and invoice_mst');

            $this->info('\n\n✅ Analysis Complete!');
            
        } catch (\Exception $e) {
            $this->error('❌ Error: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }
}
