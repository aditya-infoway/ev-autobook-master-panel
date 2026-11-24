<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Company extends Model
{
    protected $table = 'company';

    // We use custom timestamp column names (created/updated)
    public $timestamps = false;

    protected $fillable = [
        'companyName','companyAddress','countryId','stateId','cityId','pincode',
        'contactNo','whatsappNo','gmail','birthDate','registrationDate','expiryDate',
        'companySize','invoiceType','GSTNo','panNo','purchasePrefix','salesPrefix','quotationPrefix',
        'orderPrefix','bookingPrefix','docketPrefix','cashPaymentPrefix','cashReceptPrefix',
        'bankPaymentPrefix','bankReceptPrefix','invoicePrefix','journalPrefix','vehicleSrPrefix',
        'workshopPurchasePrefix','jobCardPrefix','password','created','updated',
        'businessType','moduleType','rtoPosition','purchaseBillSerial','delete'
    ];

    protected $casts = [
        'registrationDate' => 'date',
        'expiryDate' => 'date',
        'birthDate' => 'date',
        'delete' => 'boolean',
    ];

    // optional helper for created/updated access as Carbon
    public function getCreatedAttribute($value)
    {
        return $value ? Carbon::parse($value) : null;
    }

    public function getUpdatedAttribute($value)
    {
        return $value ? Carbon::parse($value) : null;
    }
}
