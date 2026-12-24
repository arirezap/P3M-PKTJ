<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Pilihan baku Jabatan Fungsional dosen PKTJ.
     *
     * @var list<string>
     */
    public const JABATAN_FUNGSIONAL_OPTIONS = [
        'Tenaga Pengajar',
        'Asisten Ahli',
        'Lektor',
        'Lektor Kepala',
        'Guru Besar',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'roles',
        'nidn_nip',
        'nip_nik',
        'jabatan_fungsional',
        'prodi_id',
        'no_telp',
        'avatar',
        'sinta_id',
        'google_scholar',
        'scopus_id',
        'keahlian',
        'bank_nama',
        'bank_rekening',
        'bank_pemilik',
        'status_aktif',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'status_aktif' => 'boolean',
            'roles' => 'array',
        ];
    }

    public function prodi(): BelongsTo
    {
        return $this->belongsTo(Prodi::class);
    }

    public function prodiLabel(): string
    {
        if (! $this->prodi) {
            return 'Non-Prodi';
        }

        return trim(($this->prodi->jenjang ? $this->prodi->jenjang.' ' : '').$this->prodi->kode_prodi);
    }

    public function resolvedNipNik(): ?string
    {
        return $this->nip_nik ?: $this->nidn_nip;
    }

    public function hasBankAccount(): bool
    {
        return filled($this->bank_nama) && filled($this->bank_rekening);
    }

    public function resolvedBankPemilik(): string
    {
        return $this->bank_pemilik ?: $this->name;
    }

    public function proposals(): HasMany
    {
        return $this->hasMany(Proposal::class);
    }

    public function researches(): HasMany
    {
        return $this->hasMany(Research::class);
    }

    public function outputs(): HasMany
    {
        return $this->hasMany(Output::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProposalReview::class, 'reviewer_id');
    }

    /**
     * Mendapatkan daftar peran pengguna yang dinormalisasi.
     *
     * @return array<string>
     */
    public function getRolesList(): array
    {
        $roles = is_array($this->roles) ? $this->roles : [];
        if (empty($roles) && ! empty($this->role)) {
            $roles = [$this->role === 'dosen' ? 'peneliti' : $this->role];
        }

        // Normalisasi agar 'dosen' dan 'peneliti' seragam
        $normalized = array_map(function ($r) {
            return $r === 'dosen' ? 'peneliti' : $r;
        }, $roles);

        return array_values(array_unique($normalized));
    }

    /**
     * Memeriksa apakah pengguna memiliki peran tertentu.
     */
    public function hasRole(string $role): bool
    {
        $roleToCheck = ($role === 'dosen') ? 'peneliti' : strtolower($role);
        $userRoles = $this->getRolesList();

        if (in_array($roleToCheck, $userRoles, true)) {
            return true;
        }

        // Kompatibilitas mundur dengan kolom role tunggal
        if ($this->role === 'admin' && $roleToCheck === 'admin') {
            return true;
        }
        if ($this->role === 'reviewer' && $roleToCheck === 'reviewer') {
            return true;
        }
        if (($this->role === 'dosen' || $this->role === 'peneliti') && ($roleToCheck === 'peneliti' || $roleToCheck === 'dosen')) {
            return true;
        }

        return false;
    }

    /**
     * Memeriksa apakah pengguna memiliki setidaknya satu peran dari daftar peran yang diberikan.
     *
     * @param  array<string>  $roles
     */
    public function hasAnyRole(array $roles): bool
    {
        foreach ($roles as $r) {
            if ($this->hasRole($r)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Memeriksa apakah pengguna memiliki lebih dari satu peran aktif.
     */
    public function isMultiRole(): bool
    {
        return count($this->getRolesList()) > 1;
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    public function isDosen(): bool
    {
        return $this->hasRole('peneliti') || $this->hasRole('dosen');
    }

    public function isPeneliti(): bool
    {
        return $this->isDosen();
    }

    public function isReviewer(): bool
    {
        return $this->hasRole('reviewer');
    }

    /**
     * Scope pengguna aktif yang memiliki peran penilai (tunggal maupun multi-peran).
     */
    public function scopeActiveReviewers($query)
    {
        return $query->where('status_aktif', true)
            ->where(function ($q) {
                $q->where('role', 'reviewer')
                    ->orWhereJsonContains('roles', 'reviewer');
            });
    }

    /**
     * Scope pengguna aktif yang memiliki peran Admin.
     */
    public function scopeActiveAdmins($query)
    {
        return $query->where('status_aktif', true)
            ->where(function ($q) {
                $q->where('role', 'admin')
                    ->orWhereJsonContains('roles', 'admin');
            });
    }

    public function appNotifications(): HasMany
    {
        return $this->hasMany(AppNotification::class);
    }

    /**
     * Mendapatkan peran aktif saat ini dari sesi atau peran prioritas pengguna.
     */
    public function getActiveRole(): string
    {
        $sessionRole = session('active_role');
        if ($sessionRole && $this->hasRole($sessionRole)) {
            return ($sessionRole === 'dosen') ? 'peneliti' : $sessionRole;
        }

        // Jika ada nilai di kolom role utama, jadikan acuan peran awal
        if (! empty($this->role) && $this->hasRole($this->role)) {
            return ($this->role === 'dosen') ? 'peneliti' : $this->role;
        }

        if ($this->isAdmin()) {
            return 'admin';
        }

        if ($this->isReviewer()) {
            return 'reviewer';
        }

        return 'peneliti';
    }

    /**
     * Menetapkan peran aktif pengguna ke dalam sesi.
     */
    public function setActiveRole(string $role): bool
    {
        $normalized = ($role === 'dosen') ? 'peneliti' : strtolower($role);
        if ($this->hasRole($normalized)) {
            session(['active_role' => $normalized]);

            return true;
        }

        return false;
    }
}
