<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductImport extends Model
{
    protected $fillable = [
        'user_id', 'file_name', 'file_path', 'status', 'total_rows', 'processed_rows',
        'created_count', 'updated_count', 'failed_count', 'errors', 'message',
        'started_at', 'finished_at',
    ];

    protected $casts = [
        'errors' => 'array',
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
    ];

    public function isRunning()
    {
        return in_array($this->status, ['pending', 'counting', 'processing']);
    }

    public function getPercentAttribute()
    {
        if ($this->status === 'completed') {
            return 100;
        }

        return $this->total_rows > 0 ? (int) floor($this->processed_rows / $this->total_rows * 100) : 0;
    }

    // Progress bar ke liye JSON
    public function toStatusArray()
    {
        return [
            'id' => $this->id,
            'file_name' => $this->file_name,
            'status' => $this->status,
            'percent' => $this->percent,
            'total_rows' => $this->total_rows,
            'processed_rows' => $this->processed_rows,
            'created_count' => $this->created_count,
            'updated_count' => $this->updated_count,
            'failed_count' => $this->failed_count,
            'errors' => array_slice($this->errors ?? [], 0, 50),
            'message' => $this->message,
            'running' => $this->isRunning(),
            'elapsed' => $this->started_at ? $this->started_at->diffInSeconds($this->finished_at ?? now(), true) : 0,
        ];
    }
}
