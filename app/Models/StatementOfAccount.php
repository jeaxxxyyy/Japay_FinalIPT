<?php

namespace App\Models;

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StatementOfAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'billing_period',
        'total_amount',
        'sent_at',
        'status',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'sent_at' => 'datetime',
    ];

    /**
     * Get the user that owns the SOA.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the orders associated with this SOA.
     */
    public function orders()
    {
        return $this->hasManyThrough(
            Order::class,
            User::class,
            'id',
            'user_id',
            'user_id',
            'id'
        );
    }

    /**
     * Scope to get SOAs for a specific billing period.
     */
    public function scopeForPeriod($query, $period)
    {
        return $query->where('billing_period', $period);
    }

    /**
     * Scope to get unsent SOAs.
     */
    public function scopeUnsent($query)
    {
        return $query->whereNull('sent_at');
    }

    /**
     * Mark SOA as sent.
     */
    public function markAsSent()
    {
        $this->update([
            'sent_at' => now(),
            'status' => 'sent',
        ]);
    }

    /**
     * Generate QR code for this SOA.
     */
    public function generateQrCode()
    {
        return QrCode::create(route('soa.show', $this));
    }

    /**
     * Get QR code as data URI.
     */
    public function getQrCodeDataUri()
    {
        try {
            $qrCode = $this->generateQrCode();
            $writer = new PngWriter();
            $result = $writer->write($qrCode);

            // Get the image string and encode as base64 data URI
            $imageString = $result->getString();
            return 'data:image/png;base64,' . base64_encode($imageString);
        } catch (\Exception $e) {
            // Return null if QR generation fails
            \Log::error('QR Code generation failed: ' . $e->getMessage());
            return null;
        }
    }
}

