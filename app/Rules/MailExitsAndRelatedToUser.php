<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use App\Models\User;
use App\Models\UserMail;

class MailExitsAndRelatedToUser implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @param string $column
     */
    public function __construct($column)
    {
        $this->column = $column;
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        // Check if the mail exists
        $mail = UserMail::where($this->column, $value)->first();

        if (!$mail) {
            return true;
        }

        $isRelatedToUser = User::where('user_mail_id', $mail->id)->exists();


        if ($isRelatedToUser) {

            return false;
        }

        return true;
    }
    
    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'The user already exists.';
    }
}
