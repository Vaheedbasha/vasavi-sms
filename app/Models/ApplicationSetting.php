<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Key/value application settings (D-04 financial year, D-09 recipients, U-16 formatting).
 */
#[Fillable(['setting_key', 'setting_value', 'updated_by'])]
class ApplicationSetting extends Model
{
    public $timestamps = true;

    /**
     * @return BelongsTo<User, $this>
     */
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
