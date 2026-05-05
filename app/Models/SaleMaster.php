<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class SaleMaster extends Model
{
    protected $table = 'KAMRAN_SAL_MST';

    protected $primaryKey = ['HSP_CODE', 'SAL_CD'];

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'HSP_CODE',
        'SAL_CD',
        'SAL_DATE',
        'CUS_CD',
        'DC_NO',
        'SM_CODE',
        'SAL_INSERT_USER',
        'SAL_INSERT_DT',
        'SAL_UPDATE_USER',
        'SAL_UPDATE_DT',
        'HSP_CODE_TO',
        'TYPE',
        'ORDTIME',
        'ORDER_NOREF',
        'BILTY',
        'KG',
        'BAGS',
        'TRANSPORT',
        'SAL_DELV_USER',
        'SAL_DELV_DT',
        'SAL_BI_UPDATE_USER',
        'SAL_BI_UPDATE_DT',
        'TR',
        'SAL_TR_UPDATE_USER',
        'SAL_TR_UPDATE_DT',
        'TR_CODE',
        'DIST_CODE',
        'TRIP_ID',
        'CAN',
        'LOC',
        'NIC',
        'TAX',
        'FILER',
        'TYPE2',
        'RATE1',
        'RATE2',
        'TYPEN',
        'TYPEC',
        'EXEMPT',
        'NAME',
        'NTN',
        'STRN',
        'PONO',
        'CLASS',
        'NICNAME',
        'FNAME',
        'REMA',
        'STRNSTATUS',
        'SPSTATUS',
        'CURR_NO',
        'CUS_CD2',
        'PR',
    ];

    protected $casts = [
        'SAL_DATE' => 'datetime',
        'SAL_INSERT_DT' => 'datetime',
        'SAL_UPDATE_DT' => 'datetime',
        'ORDTIME' => 'datetime',
        'SAL_DELV_DT' => 'datetime',
        'SAL_BI_UPDATE_DT' => 'datetime',
        'SAL_TR_UPDATE_DT' => 'datetime',
        'RATE1' => 'decimal:2',
        'RATE2' => 'decimal:2',
    ];

    protected function setKeysForSaveQuery($query): Builder
    {
        foreach ($this->primaryKey as $keyField) {
            $query->where($keyField, '=', $this->getAttribute($keyField));
        }

        return $query;
    }
}
