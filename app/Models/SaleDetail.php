<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class SaleDetail extends Model
{
    protected $table = 'KAMRAN_SAL_DTL';

    protected $primaryKey = ['HSP_CODE', 'SALD_CD', 'SNO'];

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'HSP_CODE',
        'SALD_CD',
        'SHADOW_CD',
        'SALD_QTY',
        'SALD_RATE',
        'SALD_AMT',
        'PROD_CD',
        'SALD_INSERT_USER',
        'SALD_INSERT_DT',
        'SALD_UPDATE_USER',
        'SALD_UPDATE_DT',
        'LOT_NO',
        'PRATE',
        'ORDER_NO',
        'SHADOW_CD1',
        'SNO',
        'BILTY',
        'DISC',
        'OLD_PROD',
        'OLD_SHADOW',
        'OLD_QTY',
        'OLD_RATE',
        'OLD_AMT',
        'UPDCHK',
        'REMARKS',
        'COMPANY',
        'TAX',
        'ATAX',
        'TTAX',
        'AFTERTAX',
        'CLASS',
        'QTY2',
        'PRICE2',
        'AMOUNT2',
        'TAX2',
        'ATAX2',
        'TTAX2',
        'AFTERTAX2',
        'UOM2',
        'DESC2',
        'QTY3',
    ];

    protected $casts = [
        'SALD_QTY' => 'decimal:4',
        'SALD_RATE' => 'decimal:4',
        'SALD_AMT' => 'decimal:3',
        'SALD_INSERT_DT' => 'datetime',
        'SALD_UPDATE_DT' => 'datetime',
        'PRATE' => 'decimal:2',
        'DISC' => 'decimal:3',
        'OLD_QTY' => 'decimal:4',
        'OLD_RATE' => 'decimal:4',
        'OLD_AMT' => 'decimal:4',
        'TAX' => 'decimal:2',
        'ATAX' => 'decimal:2',
        'TTAX' => 'decimal:2',
        'AFTERTAX' => 'decimal:2',
        'QTY2' => 'decimal:4',
        'PRICE2' => 'decimal:4',
        'AMOUNT2' => 'decimal:4',
        'TAX2' => 'decimal:4',
        'ATAX2' => 'decimal:4',
        'TTAX2' => 'decimal:4',
        'AFTERTAX2' => 'decimal:4',
        'QTY3' => 'decimal:4',
    ];

    protected function setKeysForSaveQuery($query): Builder
    {
        foreach ($this->primaryKey as $keyField) {
            $query->where($keyField, '=', $this->getAttribute($keyField));
        }

        return $query;
    }
}
