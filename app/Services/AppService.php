<?php

namespace App\Services;

use App\Models\AppListing;
use App\Repositories\Contracts\AppRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Encapsulates all business logic for app listings: data normalisation,
 * logo upload/purge against the public disk, and orchestration of the
 * repository. Controllers stay thin and never touch the filesystem or the
 * database directly.
 */
class AppService
{
    /**
     * Directory (relative to the "public" disk root) where logos live.
     */
    protected const LOGO_DIR = 'apps/logos';

    public function __construct(protected AppRepositoryInterface $apps)
    {
    }

    /* ----------------------------------------------------------------
     | Read operations
     | ---------------------------------------------------------------- */

    /** @return Collection<int, AppListing> */
    public function listActive(): Collection
    {
        return $this->apps->allActive();
    }

    /** @return Collection<int, AppListing> */
    public function listHot(): Collection
    {
        return $this->apps->getHotApps();
    }

    public function paginateForAdmin(int $perPage = 15): LengthAwarePaginator
    {
        return $this->apps->paginateForAdmin($perPage);
    }

    public function findBySlug(string $slug): ?AppListing
    {
        return $this->apps->findBySlug($slug);
    }

    public function findById(int $id): ?AppListing
    {
        return $this->apps->findById($id);
    }

    /** @return array{total:int, active:int, hot:int, inactive:int} */
    public function dashboardStats(): array
    {
        return $this->apps->dashboardStats();
    }

    /* ----------------------------------------------------------------
     | Write operations
     | ---------------------------------------------------------------- */

    /**
     * Create a new listing, handling an optional logo upload atomically.
     *
     * @param array<string, mixed> $data
     */
    public function create(array $data): AppListing
    {
        $logo = $this->pullFile($data, 'logo');
        $data = $this->normalize($data);

        return DB::transaction(function () use ($data, $logo) {
            if ($logo) {
                $data['logo_path'] = $this->storeLogo($logo);
            }

            return $this->apps->create($data);
        });
    }

    /**
     * Update a listing. Replaces the logo when a new file is provided and
     * purges the previous file from disk to avoid orphaned uploads.
     *
     * @param array<string, mixed> $data
     */
    public function update(int $id, array $data): AppListing
    {
        $existing = $this->apps->findById($id);

        if (! $existing) {
            throw new \RuntimeException("App listing [{$id}] not found.");
        }

        $logo = $this->pullFile($data, 'logo');
        $data = $this->normalize($data);
        $oldLogoPath = $existing->logo_path;

        $updated = DB::transaction(function () use ($id, $data, $logo) {
            if ($logo) {
                $data['logo_path'] = $this->storeLogo($logo);
            }

            return $this->apps->update($id, $data);
        });

        // Purge the previous logo only after the row was successfully updated.
        if ($logo && $oldLogoPath) {
            $this->deleteLogo($oldLogoPath);
        }

        return $updated;
    }

    /**
     * Delete a listing and physically remove its logo from disk.
     */
    public function delete(int $id): bool
    {
        $existing = $this->apps->findById($id);

        if (! $existing) {
            return false;
        }

        $logoPath = $existing->logo_path;

        $deleted = $this->apps->delete($id);

        if ($deleted && $logoPath) {
            $this->deleteLogo($logoPath);
        }

        return $deleted;
    }

    /* ----------------------------------------------------------------
     | File handling helpers
     | ---------------------------------------------------------------- */

    /**
     * Pop the uploaded file out of the data array (so it is never passed to
     * mass-assignment) and return it, or null.
     *
     * @param array<string, mixed> $data
     */
    protected function pullFile(array &$data, string $key): ?UploadedFile
    {
        $file = $data[$key] ?? null;
        unset($data[$key]);

        return $file instanceof UploadedFile ? $file : null;
    }

    /**
     * Store an uploaded logo on the public disk with a collision-proof,
     * non-guessable filename, and return its relative path.
     */
    protected function storeLogo(UploadedFile $file): string
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension());
        $filename = Str::uuid()->toString() . '.' . $extension;

        // Stored under "<public disk>/apps/logos/<uuid>.<ext>".
        return $file->storeAs(self::LOGO_DIR, $filename, 'public');
    }

    /**
     * Physically delete a logo file from the public disk if it still exists.
     */
    protected function deleteLogo(?string $path): void
    {
        if (! $path) {
            return;
        }

        $disk = Storage::disk('public');

        if ($disk->exists($path)) {
            $disk->delete($path);
        }
    }

    /* ----------------------------------------------------------------
     | Business rules / normalisation
     | ---------------------------------------------------------------- */

    /**
     * Apply business rules and coerce inbound payload values before
     * persistence.
     *
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    protected function normalize(array $data): array
    {
        // Checkboxes that are absent from a form submission mean "false".
        if (array_key_exists('is_hot', $data)) {
            $data['is_hot'] = (bool) $data['is_hot'];
        }

        if (array_key_exists('is_active', $data)) {
            $data['is_active'] = (bool) $data['is_active'];
        }

        // Clamp the rating into the valid 0.00 - 5.00 range.
        if (isset($data['rating'])) {
            $data['rating'] = max(0, min(5, (float) $data['rating']));
        }

        // Monetary fields can never be negative.
        foreach (['signup_bonus', 'min_withdrawal'] as $money) {
            if (isset($data[$money])) {
                $data[$money] = max(0, (float) $data[$money]);
            }
        }

        // Trim a stray title so the slug observer gets clean input.
        if (isset($data['title'])) {
            $data['title'] = trim((string) $data['title']);
        }

        return $data;
    }
}
