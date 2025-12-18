<?php

use Livewire\Volt\Component;
use App\Helpers\UserSsoHelper;
use App\Models\Karyawan;
use App\Models\Divisi;
use App\Models\Cabang;
use App\Models\SubDivisi;
use App\Models\Jabatan;
use App\Traits\Toast;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use App\Helpers\DataHelper;
use Illuminate\Support\Str;

new class extends Component {
    use Toast;

    public $name, $editId, $search, $jabatans, $jabatan, $detailKaryawan, $id_cabang, $users, $id_sso, $cabang, $divisi, $subDivisi, $divisis, $level, $id_jabatan;
    public $updateModal,
        $editJabatanModal,
        $createJabatanModal = false;

    public array $id_divisi = [];

    public array $id_sub_divisi = [];

    public function karyawan()
    {
        return Karyawan::when($this->search, fn (Builder $q) => $q->where("name", "like", "%$this->search%"))
            ->orderBy("name", "asc")
            ->get();
    }

    public function mount()
    {
        if (session("jabatan.level") >= 2 && session('user.id_role') != 1) {
            return redirect("/error-auth")->with(session()->flash("error", "Anda tidak memiliki akses ke halaman ini."));
        }

        $this->jabatans();
    }

    public function jabatans()
    {
        return $this->jabatans = Jabatan::orderBy("level", "asc")->get(["id", "name", "slug", "level"]);
    }

    public function refreshData()
    {
        $response = Http::withHeaders(['access-token' => session('jwt_token')])->get('https://todo.radiatorsprings.id/api/karyawan');
        $resJabatan = Http::withHeaders(['access-token' => session('jwt_token')])->get('https://todo.radiatorsprings.id/api/jabatan');


        if (! $response->successful() || ! $resJabatan->successful()) {
            return $this->error('Gagal mengambil data dari SSO, '. $response->message());
        }

        $data = $response->json(['data']);
        $jabatans = $resJabatan->json();

        foreach ($jabatans as $jabatan) {
            Jabatan::updateOrCreate([
                    'id' => $jabatan['id'],
                ], [
                    'name' => $jabatan['name'],
                    'slug' => $jabatan['slug'],
                    'level' => $jabatan['level'],
                ]);
        }

        // Ambil semua ID SSO dari data terbaru
        $validSsoIds = collect($data)->pluck('id_sso')->filter()->unique()->toArray();

        // Simpan/update karyawan
        foreach ($data as $item) {
            if (isset($item['id_sso'])) {
                Karyawan::updateOrCreate([
                    'id_sso' => $item['id_sso'],
                ], [
                    'name' => $item['nama'],
                    'email' => $item['email'],
                    'no_hp' => $item['no_hp'],
                    'id_jabatan' => $item['jabatan_id'],
                    'id_cabang' => $item['cabang_id']
                ]);
            }
        }

        // Hapus karyawan yang ID SSO-nya tidak ditemukan lagi
        Karyawan::whereNotIn('id_sso', $validSsoIds)
            ->whereNotNull('id_sso')
            ->delete();

        // Simpan ke cache
        Cache::forever('user_list', $data);

        // Perbarui tampilan karyawan di komponen
        $this->karyawan();

        $this->success('Data berhasil disinkronisasi dari SSO.');
    }


    public function detail($id)
    {
        $this->reset();
        $this->jabatans();
        $this->detailKaryawan = Karyawan::findOrFail($id);
        $this->fetchUsers();
        $this->cabang = Cabang::get(["id", "name"]);
        if ($this->detailKaryawan->id_cabang) {
            $this->divisis = Divisi::where("id_cabang", $this->detailKaryawan->id_cabang)->get();
            $this->id_divisi = $this->detailKaryawan->divisi->pluck("id")->toArray();

            $this->subDivisi = SubDivisi::whereIn("id_divisi", $this->id_divisi)->get();
            $this->id_sub_divisi = $this->detailKaryawan->subDivisi->pluck("id")->toArray();
        }
        $this->fill($this->detailKaryawan->toArray());

        $this->updateModal = true;
    }

    public function fetchUsers()
    {
        $this->users = UserSsoHelper::getUser();
    }

    public function updatedIdCabang($value)
    {
        $this->divisis = Divisi::where("id_cabang", $value)->get();

        $this->id_divisi = [];
        $this->id_sub_divisi = [];
    }

    public function updatedIdDivisi()
    {
        $this->subDivisi = SubDivisi::whereIn("id_divisi", $this->id_divisi)->get();
        $this->id_sub_divisi = [];
    }

    public function update()
    {
        $data = $this->validate([
            "name" => "required|min:3",
            "id_jabatan" => "required|exists:jabatan,id",
            "id_cabang" => "nullable|exists:cabang,id",
            "id_divisi" => "nullable|array",
            "id_sub_divisi" => "nullable|array",
        ]);

        $this->detailKaryawan->update([
            "name" => $data["name"],
            "id_cabang" => $data["id_cabang"],
            "id_jabatan" => $data["id_jabatan"],
        ]);

        $this->detailKaryawan->divisi()->sync($data["id_divisi"]);
        $this->detailKaryawan->subDivisi()->sync($data["id_sub_divisi"]);

        DataHelper::refreshKaryawan();

        $this->reset();
        $this->jabatans();
        $this->karyawan();
        $this->success("Update Data Karyawan Berhasil");
    }

    public function createJabatan()
    {
        $data = $this->validate([
            "name" => "required|min:2",
            "level" => "required|numeric|min:1|max_digits:1",
        ]);

        $data["slug"] = Str::slug($data["name"], "-");

        Jabatan::create($data);
        $this->createJabatanModal = false;
        $this->success("Berhasil Menambah Data Jabatan");
        $this->reset(["name", "level"]);
        $this->jabatans();
        $this->selectedTab = "jabatan-tab";
    }

    public function editJabatan($id)
    {
        $jabatan = Jabatan::find($id);
        $this->fill($jabatan->toArray());
        $this->editId = $jabatan->id;
        $this->editJabatanModal = true;
    }

    public function updateJabatan()
    {
        $jabatan = Jabatan::find($this->editId);

        $data = $this->validate([
            "name" => "required|min:2",
            "level" => "required|numeric|min:1|max_digits:1",
        ]);

        $data["slug"] = Str::slug($data["name"], "-");

        $jabatan->update($data);

        $this->success("Berhasil Update Data Jabatan");
        $this->reset(["name", "level", "editJabatanModal", "editId"]);
        $this->jabatans();
        $this->selectedTab = "jabatan-tab";
    }

    public function deleteJabatan()
    {
        $Jabatan = Jabatan::find($this->editId);
        $isUsedInKaryawan = Karyawan::where("id_jabatan", $this->editId)->exists();

        if ($isUsedInKaryawan) {
            $this->error("Jabatan tidak dapat dihapus karena masih digunakan di tabel karyawan.");
            return;
        }

        $Jabatan->delete();

        $this->reset(["name", "level", "editJabatanModal", "editId"]);
        $this->jabatans();
        $this->success("Data Jabatan Berhasil Dihapus");
    }

    public function resetForm()
    {
        $this->reset();
        $this->jabatans();
    }

    public function with(): array
    {
        return [
            "karyawan" => $this->karyawan(),
        ];
    }
}; ?>

<div>
    <x-header title="Data Karyawan" separator progress-indicator size="text-3xl">
        <x-slot:middle class="order-3 sm:order-2 w-full sm:w-auto !justify-end">
            <x-input placeholder="Search..." wire:model.live.debounce="search" clearable icon="o-magnifying-glass" @click.stop="$dispatch('mary-search-open')" />
        </x-slot>
        <x-slot:actions>
            <x-button
                wire:click="refreshData"
                icon="o-arrow-path"
                class="btn btn-outline btn-primary border-[#ff8912] !text-[#ff8912] hover:!bg-[#ff8912] hover:!border-[#ff8912] hover:!text-base-100"
                spinner="refreshData"
            />
        </x-slot>
    </x-header>

    <div class="flex flex-wrap gap-3 mb-3">
        {{-- <x-button label="Jabatan" @click="$wire.createJabatanModal = true" icon="o-plus" class="btn btn-outline btn-sm btn-primary" /> --}}
        @foreach ($jabatans as $jb)
            <x-button label="{{ $jb->name }}" wire:click="editJabatan({{ $jb->id }})" spinner class="btn-outline btn-sm" />
        @endforeach
    </div>

    <div class="overflow-x-auto">
        <table class="table table-xs">
            <thead>
                <tr class="uppercase text-xs font-semibold">
                    <th class="w-2">No</th>
                    <th>Nama</th>
                    <th>Jabatan</th>
                    <th>Cabang</th>
                    <th>Divisi</th>
                    <th>Sub Divisi</th>
                    <th>No Hp</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($karyawan as $item)
                    <tr class="hover:bg-base-300" wire:click="detail({{ $item->id }})">
                        <td>{{ $loop->index + 1 }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->jabatan->name ?? "" }}</td>
                        <td>{{ $item->cabang->name ?? "Belum Ada" }}</td>
                        <td>
                            <div class="flex gap-2 flex-grow">
                                @forelse ($item->divisi as $divisi)
                                    {!! $divisi->name !!}
                                    @unless ($loop->last)
                                        {{ ", " }}
                                    @endunless
                                @empty
                                    Belum ada
                                @endforelse
                            </div>
                        </td>
                        <td>
                            <div class="flex gap-2 flex-grow">
                                @forelse ($item->subDivisi as $sub)
                                    {!! $sub->name !!}
                                    @unless ($loop->last)
                                        {{ ", " }}
                                    @endunless
                                @empty
                                    Belum ada
                                @endforelse
                            </div>
                        </td>
                        <td>{{ $item->no_hp ?? '—' }}</td>

                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <x-modal wire:model="updateModal" title="Update Data Karyawan" boxClass="!max-w-2xl w-full !max-h-[80vh] !overflow-y-auto">
        <x-form wire:submit="update">
            @if ($updateModal == true)
                <div class="flex flex-col md:flex-row w-full gap-3 md:gap-4">
                    <div class="md:w-1/2 w-full">
                        <x-input wire:model="name" label="Nama" />
                    </div>
                    <div class="md:w-1/2 w-full">
                        <x-choices label="Jabatan" wire:model="id_jabatan" :options="$jabatans" placeholder="Pilih Jabatan" single />
                    </div>
                </div>
                <div class="flex flex-col md:flex-row w-full gap-3 md:gap-4">
                    <div class="md:w-1/2 w-full">
                        <x-choices label="Cabang" wire:model.live="id_cabang" :options="$cabang" placeholder="Pilih Cabang" single />
                    </div>
                    <div class="md:w-1/2 w-full">
                        @if ($id_cabang)
                            <x-choices-offline
                            label="Divisi"
                            wire:model.live="id_divisi"
                            :options="$divisis"
                            searchable
                            placeholder="Pilih Divisi" />
                        @endif
                    </div>
                </div>

                @if ($id_divisi)
                    <x-choices-offline
                    label="Sub Divisi"
                    wire:model="id_sub_divisi"
                    :options="$subDivisi"
                    searchable
                    placeholder="Pilih Sub Divisi" />
                @endif
            @endif

            <x-slot:actions>
                <x-button label="Update" type="submit" icon="o-paper-airplane" spinner="update" class="bg-[#ff8912] hover:bg-[#ff8712] text-white hover:text-white" />
            </x-slot>
        </x-form>
    </x-modal>

    <x-modal wire:model="createJabatanModal" title="Tambah Jabatan">
        <x-form wire:submit="createJabatan">
            <x-input wire:model="name" label="Nama Jabatan" />
            <x-input wire:model="level" label="Level" type="number" />
            <x-slot:actions>
                <x-button label="Cancel" @click="$wire.createJabatanModal = false" />
                <x-button
                    label="Submit"
                    type="submit"
                    icon="o-paper-airplane"
                    spinner="createJabatan"
                    class="bg-[#ff8912] hover:bg-[#ff8712] hover:scale-105 transition-all duration-300 text-white hover:text-white"
                />
            </x-slot>
        </x-form>
    </x-modal>

    <x-modal wire:model="editJabatanModal" title="Edit Jabatan">
        <x-form wire:submit="updateJabatan">
            <x-input wire:model="name" label="Nama Jabatan" />
            <x-input wire:model="level" label="Level" type="number" />
            <x-slot:actions>
                <div class="w-full flex justify-between items-center">
                    <div>
                        <x-button label="Hapus" wire:click="deleteJabatan" wire:confirm="Yakin Hapus Jabatan {{ $name }}?" spinner class="btn-error" />
                    </div>
                    <div class="flex items-center gap-2">
                        <x-button label="Cancel" wire:click="resetForm" spinner="resetForm" />
                        <x-button
                            label="Submit"
                            type="submit"
                            icon="o-paper-airplane"
                            spinner="updateJabatan"
                            class="bg-[#ff8912] hover:bg-[#ff8712] hover:scale-105 transition-all duration-300 text-white hover:text-white"
                        />
                    </div>
                </div>
            </x-slot>
        </x-form>
    </x-modal>
</div>