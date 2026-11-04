<?php

namespace Database\Seeders;

use App\Models\Frame;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class FrameAssetSeeder extends Seeder
{
    public function run(): void
    {
        foreach (File::files(public_path('frames')) as $file) {
            if (strtolower($file->getExtension()) !== 'png') {
                continue;
            }

            $filename = $file->getFilename();
            $name = $file->getFilenameWithoutExtension();
            $layout = '4strip';
            $base = $name;

            foreach (['1big', '1strip', '2x2', '4flat', '4strip', '6strip'] as $candidate) {
                $suffix = '_' . $candidate;
                if (str_ends_with($name, $suffix)) {
                    $layout = $candidate;
                    $base = substr($name, 0, -strlen($suffix));
                    break;
                }
            }

            $theme = collect([
                'valentine', 'birthday', 'christmas', 'halloween', 'newyear',
                'summer', 'winter', 'easter', 'grad', 'wedding', 'baby',
                'travel', 'retro',
            ])->first(fn (string $value) => str_contains($base, $value)) ?? 'custom';

            Frame::updateOrCreate(
                ['id' => 'asset-' . substr(sha1($name), 0, 16)],
                [
                    'name' => ucwords(str_replace(['-', '_'], ' ', $name)),
                    'theme' => $theme,
                    'layout' => $layout,
                    'url' => 'frames/' . $filename,
                ],
            );
        }
    }
}
