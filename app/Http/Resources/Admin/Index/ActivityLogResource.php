<?php

namespace App\Http\Resources\Admin\Index;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ActivityLogResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $changes = $this->properties;
        $actionType = $this->event; // 'created', 'updated', or 'deleted'
        $changeSummary = [];

        // Handle perubahan berdasarkan jenis event
        if ($actionType === 'created' && !empty($changes['attributes'])) {
            // Jika data baru dibuat, hanya tampilkan atribut baru
            foreach ($changes['attributes'] as $attribute => $newValue) {
                $changeSummary[] = [
                    'attribute' => $attribute,
                    'old_value' => null, // Tidak ada old_value
                    'new_value' => $newValue,
                ];
            }
        } elseif ($actionType === 'updated' && !empty($changes['attributes'])) {
            // Jika data diperbarui, tampilkan perbedaan antara old dan new
            foreach ($changes['attributes'] as $attribute => $newValue) {
                $oldValue = $changes['old'][$attribute] ?? null;

                $changeSummary[] = [
                    'attribute' => $attribute,
                    'old_value' => $oldValue,
                    'new_value' => $newValue,
                ];
            }
        } elseif ($actionType === 'deleted' && !empty($changes['old'])) {
            // Jika data dihapus, hanya tampilkan nilai lama (karena tidak ada yang baru)
            foreach ($changes['old'] as $attribute => $oldValue) {
                $changeSummary[] = [
                    'attribute' => $attribute,
                    'old_value' => $oldValue,
                    'new_value' => null, // Data sudah dihapus, jadi tidak ada nilai baru
                ];
            }
        }

        return [
            'id' => $this->id,
            'email' => optional($this->causer)->email,
            'model' => $this->log_name,
            'action_type' => $actionType,
            'created_at' => $this->created_at->format('Y-m-d H:i'),
            'changes' => $changeSummary,
        ];
    }
}
