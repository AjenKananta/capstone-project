class MedicalRecord extends Model
{
    protected $fillable = [
        'queue_id',
        'complaint',
        'diagnosis',
        'treatment',
        'medicine',
        'doctor_note',
        'checkup_date'
    ];

    public function queue()
    {
        return $this->belongsTo(Queue::class);
    }
}
