<?php

namespace App\Console\Commands;

use App\CentralLogics\Helpers;
use App\Models\PlannerEvent;
use Illuminate\Console\Command;
use Illuminate\Http\UploadedFile;

class SeedDemoEventImages extends Command
{
    protected $signature = 'planner:seed-demo-event-images';

    protected $description = 'Attach local screenshot assets as approved gallery images for demo public events';

    public function handle(): int
    {
        $galleryPath = 'planner-event-gallery';
        $galleryDirectory = 'planner-event-gallery/';
        $seedDefinitions = [
            'city-business-expo-2026' => [
                'source' => base_path('08_preview8.png'),
                'caption' => 'City Business Expo 2026 demo cover',
                'alt' => 'Expo keynote audience',
            ],
            'planner-marketplace-validation-event' => [
                'source' => base_path('09_preview9.png'),
                'caption' => 'Planner Marketplace Validation Event demo cover',
                'alt' => 'Planner marketplace event overview',
            ],
            'phase-16-pending-public-event' => [
                'source' => base_path('10_preview10.png'),
                'caption' => 'Phase 16 Pending Public Event demo cover',
                'alt' => 'Phase 16 event planning preview',
            ],
            'phase-17-charged-public-event' => [
                'source' => base_path('09_preview9.png'),
                'caption' => 'Phase 17 Charged Public Event demo cover',
                'alt' => 'Charged public event preview',
            ],
        ];

        foreach ($seedDefinitions as $slug => $definition) {
            $event = PlannerEvent::query()->where('slug', $slug)->first();

            if (! $event) {
                $this->warn("Skipped {$slug}: event not found.");
                continue;
            }

            if (! is_file($definition['source'])) {
                $this->warn("Skipped {$slug}: source image missing at {$definition['source']}.");
                continue;
            }

            $event->media()
                ->where('uploaded_by_type', 'seed')
                ->get()
                ->each(function ($media) use ($galleryDirectory) {
                    if ($media->file_name) {
                        Helpers::check_and_delete($galleryDirectory, $media->file_name);
                    }

                    $media->delete();
                });

            $uploadedFile = new UploadedFile(
                $definition['source'],
                basename($definition['source']),
                mime_content_type($definition['source']) ?: 'image/png',
                null,
                true
            );

            $fileName = Helpers::upload($galleryDirectory, $uploadedFile->getClientOriginalExtension(), $uploadedFile);
            $coverImageUrl = Helpers::get_full_url($galleryPath, $fileName, Helpers::getDisk());

            $event->media()->create([
                'uploaded_by_type' => 'seed',
                'uploaded_by_name' => 'Demo Seeder',
                'uploaded_by_email' => 'demo-seeder@planna.local',
                'file_name' => $fileName,
                'media_type' => 'image',
                'mime_type' => $uploadedFile->getMimeType() ?: 'image/png',
                'caption' => $definition['caption'],
                'is_approved' => true,
            ]);

            $event->forceFill([
                'gallery' => [[
                    'url' => $coverImageUrl,
                    'alt' => $definition['alt'],
                ]],
            ])->save();

            $this->info("Seeded {$event->title} with {$fileName}.");
        }

        return self::SUCCESS;
    }
}