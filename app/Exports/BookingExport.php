<?php

namespace App\Exports;

use App\Models\Booking;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class BookingExport implements FromView
{
    protected $search;

    protected $rangeTanggal;

    public function __construct($search = '', $rangeTanggal = null)
    {
        $this->search = $search;
        $this->rangeTanggal = $rangeTanggal;
    }

    public function view(): View
    {
        $bookings = Booking::latest()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('no_wa', 'like', '%'.$this->search.'%')
                        ->orWhere('jenis_mobil', 'like', '%'.$this->search.'%')
                        ->orWhere('lokasi', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->rangeTanggal, function ($query) {
                if (str_contains($this->rangeTanggal, ' to ')) {
                    [$start, $end] = explode(' to ', $this->rangeTanggal);

                    $start = \Carbon\Carbon::parse($start)->startOfDay();
                    $end = \Carbon\Carbon::parse($end)->endOfDay();

                    $query->whereBetween('created_at', [$start, $end]);
                } else {
                    $query->whereDate('created_at', $this->rangeTanggal);
                }
            })
            ->get();

        return view('exports.bookings', [
            'bookings' => $bookings,
            'range' => $this->rangeTanggal,
        ]);
    }
}
