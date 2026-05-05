<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class AccountMaster extends Model
{
    protected $table = 'KAMRAN_ACCOUNT_MASTER';

    protected $primaryKey = ['ACC_HSP_CODE', 'ACC_NO'];

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'ACC_HSP_CODE',
        'ACC_NO',
        'ACC_ID',
        'ACC_DESC',
        'ACC_CATNO1',
        'ACC_CATNO2',
        'ACC_CATNO3',
        'ACC_CATNO4',
        'ACC_LOC_NO',
        'ACC_CURR_NO',
        'ACC_BLS_NO',
        'ACC_INS_NO',
        'ACC_GST_TAG',
        'ACC_NTN_NO',
        'ACC_NTN_EXP_DT',
        'ACC_STAX_NO',
        'ACC_STAX_DT',
        'ACC_ACTIVE',
        'ACC_INSERT_USER',
        'ACC_INSERT_DT',
        'ACC_UPDATE_USER',
        'ACC_UPDATE_DT',
        'ACC_TYPE',
        'ACCLIMIT',
        'CURBAL',
        'OPEDATE',
        'AMOUNT',
        'AMOUNT2',
        'ACC_NO_SUS',
        'ACC_ACC_NO',
        'ACC_DEBIT',
        'ACC_CREDIT',
        'ACC_DESCC',
        'ACC_NIC_NO',
        'TAX',
        'REG_NAME',
        'EXEMPT',
        'EXEMPTNO',
        'STATUS',
        'STRNSTATUS',
        'FBRSTATUS',
        'SPSTATUS',
        'ACC_TYPE2',
        'CURR_NO',
    ];

    protected $casts = [
        'ACC_NTN_EXP_DT' => 'datetime',
        'ACC_STAX_DT' => 'datetime',
        'ACC_INSERT_DT' => 'datetime',
        'ACC_UPDATE_DT' => 'datetime',
        'OPEDATE' => 'datetime',
        'ACCLIMIT' => 'decimal:4',
        'AMOUNT' => 'decimal:2',
        'AMOUNT2' => 'decimal:2',
        'ACC_DEBIT' => 'decimal:4',
        'ACC_CREDIT' => 'decimal:4',
    ];

    protected function setKeysForSaveQuery($query): Builder
    {
        foreach ($this->primaryKey as $keyField) {
            $query->where($keyField, '=', $this->getAttribute($keyField));
        }

        return $query;
    }
}
