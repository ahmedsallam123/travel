<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserMail extends Model
{
    use HasFactory;

    protected $table = "user_mails";
    protected $fillable = [
        "mail",
        "otp_expire_at",
        "otp",
        "phone",
        "phone_verified_at",
        "is_verified"
    ];

    public function user()
    {
        return $this->HasOne(User::class, "user_mail_id", "id");
    }
}
