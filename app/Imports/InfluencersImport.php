<?php
namespace App\Imports;

use App\Jobs\InfluencerImportJob;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Collection;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Auth;

class InfluencersImport implements
    ToCollection,
    WithHeadingRow,
    WithChunkReading,
    ShouldQueue
{
    protected $authId;

    public function __construct($authId)
    {
        $this->authId = $authId;
    }
    public function collection(Collection $rows)
    {
        InfluencerImportJob::dispatch($rows , $this->authId);
    }

    public function chunkSize(): int
    {
        return 1000;
    }
}
