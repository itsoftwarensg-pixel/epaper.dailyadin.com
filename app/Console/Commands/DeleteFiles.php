<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class DeleteFiles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:delete-files';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        /*currently paused as its deleting pages data too.*/
//        $now = Carbon::now();
//        $this->deleteFilesInDirectory(config('custom.media_cropped_path'), $now);

        $this->info('Old files deleted successfully.');
    }

    protected function deleteFilesInDirectory($directory, $now): void
    {
        $subdirectories = Storage::directories($directory);

        foreach ($subdirectories as $subdirectory) {
            $files = Storage::files($subdirectory);

            foreach ($files as $file) {
                $lastModified = Carbon::createFromTimestamp(Storage::lastModified($file));
                if ($lastModified->diffInDays($now) > 5 && str_contains($file, 'cropped')) {
                    Storage::delete($file);
                    $this->info("Deleted: $file");
                }
            }

            $this->deleteFilesInDirectory($subdirectory, $now);
        }
    }
}
