<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\DB;

class DoesNotExitsInRoomReservation implements Rule
{
    protected $from;
    protected $to;
    protected $room_ids;


    public function __construct($from, $to, $room_ids)
    {
        $this->from = $from;
        $this->to = $to;
        $this->room_ids = $room_ids;
    }


    public function passes($attribute, $value)
    {
        $room_ids = DB::table('room_reservation_details')
            ->join('room_reservations', 'room_reservations.id', '=', 'room_reservation_details.room_reservation_id')
            ->whereIn('room_reservation_details.room_id', $this->room_ids)
            ->where(function ($query) {
                $query->where(function ($q) {
                    // Check if new reservation overlaps with existing ones
                    $q->where('room_reservations.from', '<=', $this->to)
                        ->where('room_reservations.to', '>=', $this->from);
                });
            })
            ->pluck('room_reservation_details.room_id')
            ->toArray();

        return count($room_ids) === 0;
    }
    public function message()
    {
        return ' the room :attribute is already reserved';
    }
}
