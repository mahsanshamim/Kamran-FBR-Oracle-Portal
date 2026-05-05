<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class AccountDetail extends Model
{
    protected $table = 'KAMRAN_ACCOUNT_DETAIL';

    protected $primaryKey = ['ACCD_HSP_CODE', 'ACCD_NO', 'ACCD_SR_NO'];

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'ACCD_HSP_CODE',
        'ACCD_NO',
        'ACCD_SR_NO',
        'ACCD_PH_NO',
        'ACCD_CEL_NO',
        'ACCD_FAX_NO',
        'ACCD_EMAIL',
        'ACCD_ADR1',
        'ACCD_ADR2',
        'ACCD_ACTIVE',
        'ACD_INSERT_USER',
        'ACD_INSERT_DT',
        'ACD_UPDATE_USER',
        'ACD_UPDATE_DT',
        'NAME',
        'MS',
        'COMPANY',
        'PROPRIETER',
        'PARTNER',
        'CNIC',
        'MAC_QTY',
        'NTN',
        'STRN',
        'MAC_BRAND',
        'MAC_HEAD',
        'GAR_NAME',
        'GAR_COMP',
        'GAR_ADD',
        'GAR_NIC',
        'GAR_PTCL',
        'GAR_CELL',
    ];

    protected $casts = [
        'ACD_INSERT_DT' => 'datetime',
        'ACD_UPDATE_DT' => 'datetime',
        'MAC_QTY' => 'float',
    ];

    protected function setKeysForSaveQuery($query): Builder
    {
        foreach ($this->primaryKey as $keyField) {
            $query->where($keyField, '=', $this->getAttribute($keyField));
        }

        return $query;
    }
}
