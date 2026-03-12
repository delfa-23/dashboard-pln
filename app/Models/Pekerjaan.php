<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Pekerjaan extends Model
{
    protected $table = 'pekerjaan';

    protected $fillable = [
        'user_id',
        'pekerjaan',
        'link_pekerjaan',
        'type',
        'status',
        'deadline_mode',
        'deadline_date',
        'deadline_weekday',
        'deadline_day',
        'deadline_month',
        'deadline_year_day',
        'tutorial',
        'link_tutorial',
        'catatan',
    ];

    protected $casts = [
        'deadline_date' => 'date',
        'pekerjaan' => 'array',
        'link_pekerjaan' => 'array',
        'tutorial' => 'array',
        'link_tutorial' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getNextDeadlineAttribute()
    {
        if ($this->deadline_mode === 'manual' && $this->deadline_date) {
            return Carbon::parse($this->deadline_date);
        }

        if ($this->deadline_mode === 'weekly') {
            return now()->next($this->deadline_weekday);
        }

        if ($this->deadline_mode === 'monthly' && $this->deadline_day) {
            return now()->day($this->deadline_day);
        }

        if ($this->deadline_mode === 'yearly' && $this->deadline_month && $this->deadline_year_day) {
            return Carbon::create(
                now()->year,
                $this->deadline_month,
                $this->deadline_year_day
            );
        }

        return null;
    }

    public function getTutorialStringAttribute()
    {
        $tutorial = $this->tutorial;

        // Kalau string JSON, decode
        if (is_string($tutorial)) {
            $decoded = json_decode($tutorial, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $tutorial = $decoded;
            }
        }

        // Sekarang tutorial bisa string, array, atau nested array
        if (is_array($tutorial)) {
            // Flatten array jadi string
            $flatten = function ($arr) use (&$flatten) {
                $result = [];
                foreach ($arr as $item) {
                    if (is_array($item)) {
                        $result[] = $flatten($item); // rekursif
                    } else {
                        $result[] = $item;
                    }
                }
                return implode(' ', $result);
            };
            return $flatten($tutorial);
        }

        // Kalau bukan array, paksa string
        return (string) $tutorial;
    }

    public function getLinkPekerjaanStringAttribute()
    {
        $link = $this->link_pekerjaan;

        // Kalau string JSON, decode dulu
        if (is_string($link)) {
            $decoded = json_decode($link, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $link = $decoded;
            }
        }

        // Sekarang link bisa array, nested array, atau string
        if (is_array($link)) {
            // Flatten jadi satu string
            $flatten = function ($arr) use (&$flatten) {
                $result = [];
                foreach ($arr as $item) {
                    if (is_array($item)) {
                        $result[] = $flatten($item); // rekursif
                    } else {
                        $result[] = $item;
                    }
                }
                return implode(' ', $result);
            };
            return $flatten($link);
        }

        return (string) $link; // paksa string kalau bukan array
    }
}
