<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PriceItem extends Model
{
    protected $fillable = [
        'node_id',
        'sku',
        'label',

        // DISKON KHUSUS (GLOBAL)
        'id_kategori',

        // HARGA NORMAL
        'price_konsumen',
        'price_reseller',
        'price_grosir_satu',
        'price_grosir_dua',
        'price_distributor',
        'price_marketplace',
        'price_bottom', 

        // HARGA PROMO
        'promo_konsumen',
        'promo_reseller',
        'promo_grosir_satu',
        'promo_grosir_dua',
        'promo_distributor',
        'promo_marketplace',
        'promo_bottom', 

        // PROMO (harga trik marketing)
        'diskon_konsumen',
        'diskon_reseller',
        'diskon_grosir_satu',
        'diskon_grosir_dua',
        'diskon_distributor',
        'diskon_marketplace', 
        'diskon_bottom',

        // DISKON KHUSUS
        'diskon_konsumen_enabled',
        'diskon_konsumen_id',
        'diskon_reseller_enabled',
        'diskon_reseller_id',
        'diskon_grosir_satu_enabled',
        'diskon_grosir_satu_id',
        'diskon_grosir_dua_enabled',
        'diskon_grosir_dua_id',
        'diskon_distributor_enabled',
        'diskon_distributor_id',
        'diskon_marketplace_enabled',
        'diskon_marketplace_id',
        'diskon_bottom_enabled',
        'diskon_bottom_id',

        'unit',
        'pemasangan',
        'keterangan',
        'is_active',
    ];

    protected $casts = [
        'diskon_konsumen_enabled'     => 'boolean',
        'diskon_reseller_enabled'     => 'boolean',
        'diskon_grosir_satu_enabled'  => 'boolean',
        'diskon_grosir_dua_enabled'   => 'boolean',
        'diskon_distributor_enabled'  => 'boolean',
        'diskon_marketplace_enabled'  => 'boolean',
        'diskon_bottom_enabled'       => 'boolean',
        'is_active'                   => 'boolean',
    ];

    public const TIERS = [
        'konsumen',
        'reseller',
        'grosir_satu',
        'grosir_dua',
        'distributor',
        'marketplace',
        'bottom',
    ];

    /** Pemetaan kolom harga normal & promo per-tier */
    private const PRICE_COL = [
        'konsumen'     => 'price_konsumen',
        'reseller'     => 'price_reseller',
        'grosir_satu'  => 'price_grosir_satu',
        'grosir_dua'   => 'price_grosir_dua',
        'distributor'  => 'price_distributor',
        'marketplace'  => 'price_marketplace',
        'bottom'       => 'price_bottom',
    ];

    private const PROMO_COL = [
        'konsumen'     => 'diskon_konsumen',
        'reseller'     => 'diskon_reseller',
        'grosir_satu'  => 'diskon_grosir_satu',
        'grosir_dua'   => 'diskon_grosir_dua',
        'distributor'  => 'diskon_distributor',
        'marketplace'  => 'diskon_marketplace',
        'bottom'       => 'diskon_bottom',
    ];

    /** Pemetaan kolom override (enabled + id diskon) per-tier */
    private const OVERRIDE_ENABLED_COL = [
        'konsumen'     => 'diskon_konsumen_enabled',
        'reseller'     => 'diskon_reseller_enabled',
        'grosir_satu'  => 'diskon_grosir_satu_enabled',
        'grosir_dua'   => 'diskon_grosir_dua_enabled',
        'distributor'  => 'diskon_distributor_enabled',
        'marketplace'  => 'diskon_marketplace_enabled',
        'bottom'       => 'diskon_bottom_enabled',
    ];

    private const OVERRIDE_ID_COL = [
        'konsumen'     => 'diskon_konsumen_id',
        'reseller'     => 'diskon_reseller_id',
        'grosir_satu'  => 'diskon_grosir_satu_id',
        'grosir_dua'   => 'diskon_grosir_dua_id',
        'distributor'  => 'diskon_distributor_id',
        'marketplace'  => 'diskon_marketplace_id',
        'bottom'       => 'diskon_bottom_id',
    ];
    
    public function node()               { return $this->belongsTo(Node::class); }
    public function merkKendaraan()      { return $this->belongsToMany(Merk::class, 'merk_price_items', 'id_price_item', 'id_merk');}
    public function diskonGlobal()       { return $this->belongsTo(Diskon::class, 'id_diskon');}
    public function diskonKonsumen()     { return $this->belongsTo(Diskon::class, 'diskon_konsumen_id'); }
    public function diskonReseller()     { return $this->belongsTo(Diskon::class, 'diskon_reseller_id'); }
    public function diskonGrosirSatu()   { return $this->belongsTo(Diskon::class, 'diskon_grosir_satu_id'); }
    public function diskonGrosirDua()    { return $this->belongsTo(Diskon::class, 'diskon_grosir_dua_id'); }
    public function diskonDistributor()  { return $this->belongsTo(Diskon::class, 'diskon_distributor_id'); }
    public function diskonMarketplace()  { return $this->belongsTo(Diskon::class, 'diskon_marketplace_id'); }
    public function diskonBottom()       { return $this->belongsTo(Diskon::class, 'diskon_bottom_id'); }
    public function option()             { return $this->belongsTo(PriceOption::class, 'price_option_id'); }
    public function price_option()       { return $this->belongsTo(PriceOption::class, 'id_kategori'); }

    public function finalPriceFor(string $tier): int
    {
        $base = $this->getPriceNormal($tier);

        // 1) Override per-tier?
        $override = $this->effectiveOverrideDiscount($tier);
        if ($override) {
            return $this->apply($base, $override);
        }

        // 2) Global?
        if ($this->hasActiveGlobalDiscount()) {
            return $this->apply($base, $this->diskonGlobal);
        }

        // 3) Promo manual (angka final) jika ada
        $promo = $this->getPromoPrice($tier);
        if (!is_null($promo)) {
            return max(0, $promo);
        }

        // 4) Normal
        return max(0, $base);
    }

    /** Shortcut khusus konsumen (kalau mau dipakai di Blade lama) */
    public function finalPriceKonsumen(): int
    {
        return $this->finalPriceFor('konsumen');
    }

    /** Ambil harga normal dari kolom price_* */
    private function getPriceNormal(string $tier): int
    {
        $col = self::PRICE_COL[$tier] ?? null;
        return (int) ($col ? ($this->{$col} ?? 0) : 0);
    }

    /** Ambil harga promo manual dari kolom diskon_* (nilai final) */
    private function getPromoPrice(string $tier): ?int
    {
        $col = self::PROMO_COL[$tier] ?? null;
        if (!$col) return null;
        $val = $this->{$col} ?? null;
        return is_null($val) ? null : (int) $val;
    }

    /** Diskon override efektif untuk tier (kalau enabled & valid) */
    private function effectiveOverrideDiscount(string $tier): ?Diskon
    {
        $enabledCol = self::OVERRIDE_ENABLED_COL[$tier] ?? null;
        $idCol      = self::OVERRIDE_ID_COL[$tier] ?? null;

        if (!$enabledCol || !$idCol) return null;
        if (!($this->{$enabledCol} ?? false)) return null;

        // Ambil via relasi yang sesuai
        $relName = match ($tier) {
            'konsumen'     => 'diskonKonsumen',
            'distributor'  => 'diskonDistributor',
            'reseller'     => 'diskonReseller',
            'grosir_satu'  => 'diskonGrosirSatu',
            'grosir_dua'   => 'diskonGrosirDua',
            'marketplace'  => 'diskonMarketplace',
            'bottom'       => 'diskonBottom',
            default        => null,
        };
        if (!$relName) return null;

        /** @var \App\Models\Diskon|null $d */
        $d = $this->{$relName};
        return ($d && $d->isValid()) ? $d : null;
    }

    /** Terapkan diskon (percent/nominal) ke harga dasar */
    private function apply(int $base, Diskon $d): int
    {
        if ($d->type === 'percent') {
            $pot = (int) floor($base * (floatval($d->value) / 100));
            return max(0, $base - $pot);
        }
        return max(0, $base - (int) floatval($d->value));
    }

    /* ===================== HELPERS ===================== */

    public function hasActiveGlobalDiscount(): bool
    {
        return (bool) $this->diskonGlobal?->isValid();
    }

    /** (Opsional) helper untuk eager load semua relasi diskon */
    public function scopeWithAllDiscounts($q)
    {
        return $q->with([
            'diskonGlobal',
            'diskonKonsumen',
            'diskonDistributor',
            'diskonReseller',
            'diskonGrosirSatu',
            'diskonGrosirDua',
            'diskonMarketplace',
            'diskonBottom',
        ]);
    }
}
