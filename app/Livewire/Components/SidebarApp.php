<?php

namespace App\Livewire\Components;

use App\Models\Jabatan;
use App\Models\Karyawan;
use App\Models\Node;
use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Str;

class SidebarApp extends Component
{
    public function render()
    {
        $user = User::find(session('user.id'));

        return view('livewire.components.sidebar-app', compact('user'));
    }
}
