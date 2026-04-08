<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Cursor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Tạo tài khoản Admin
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password'),
        ]);

        // Tạo danh mục
        $anime = Category::create(['name' => 'Anime']);
        $game  = Category::create(['name' => 'Game']);
        $cute  = Category::create(['name' => 'Cute']);

        // Đảm bảo thư mục tồn tại
        Storage::disk('public')->makeDirectory('cursors/images');
        Storage::disk('public')->makeDirectory('cursors/files');

        // Danh sách sản phẩm mẫu
        $cursorsData = [
            // ===== ANIME (5 sản phẩm) =====
            ['name' => 'Naruto Shuriken',    'category_id' => $anime->id, 'color' => [255, 120, 30]],
            ['name' => 'Sailor Moon Wand',   'category_id' => $anime->id, 'color' => [255, 105, 180]],
            ['name' => 'Dragon Ball Star',   'category_id' => $anime->id, 'color' => [255, 200, 0]],
            ['name' => 'One Piece Jolly',    'category_id' => $anime->id, 'color' => [220, 50, 50]],
            ['name' => 'Attack on Titan',    'category_id' => $anime->id, 'color' => [100, 180, 100]],

            // ===== GAME (5 sản phẩm) =====
            ['name' => 'Minecraft Sword',    'category_id' => $game->id, 'color' => [80, 200, 80]],
            ['name' => 'Valorant Crosshair', 'category_id' => $game->id, 'color' => [255, 70, 85]],
            ['name' => 'League of Legends',  'category_id' => $game->id, 'color' => [0, 180, 230]],
            ['name' => 'Genshin Impact',     'category_id' => $game->id, 'color' => [160, 120, 255]],
            ['name' => 'Among Us Crewmate',  'category_id' => $game->id, 'color' => [255, 0, 0]],

            // ===== CUTE (5 sản phẩm) =====
            ['name' => 'Paw Print Pink',     'category_id' => $cute->id, 'color' => [255, 150, 200]],
            ['name' => 'Rainbow Star',       'category_id' => $cute->id, 'color' => [255, 200, 100]],
            ['name' => 'Kitty Face',         'category_id' => $cute->id, 'color' => [255, 180, 220]],
            ['name' => 'Heart Cursor',       'category_id' => $cute->id, 'color' => [255, 80, 120]],
            ['name' => 'Bunny Ears',         'category_id' => $cute->id, 'color' => [200, 160, 255]],
        ];

        foreach ($cursorsData as $index => $data) {
            // Tạo ảnh placeholder bằng GD
            $imageName = 'cursors/images/cursor_' . ($index + 1) . '.png';
            $this->createPlaceholderImage($data['name'], $data['color'], $imageName);

            // Tạo file cursor giả (.cur placeholder)
            $fileName = 'cursors/files/cursor_' . ($index + 1) . '.cur';
            Storage::disk('public')->put($fileName, 'CURSOR_FILE_PLACEHOLDER');

            Cursor::create([
                'name' => $data['name'],
                'category_id' => $data['category_id'],
                'image' => $imageName,
                'file_download' => $fileName,
            ]);
        }
    }

    /**
     * Tạo ảnh placeholder hình con trỏ chuột đơn giản bằng GD.
     */
    private function createPlaceholderImage(string $name, array $rgb, string $path): void
    {
        $size = 200;
        $img = imagecreatetruecolor($size, $size);

        // Nền trong suốt
        imagesavealpha($img, true);
        $transparent = imagecolorallocatealpha($img, 0, 0, 0, 127);
        imagefill($img, 0, 0, $transparent);

        // Màu chủ đạo
        $mainColor = imagecolorallocate($img, $rgb[0], $rgb[1], $rgb[2]);
        $white = imagecolorallocate($img, 255, 255, 255);
        $darkColor = imagecolorallocate($img, (int)($rgb[0] * 0.6), (int)($rgb[1] * 0.6), (int)($rgb[2] * 0.6));

        // Vẽ hình con trỏ chuột (mũi tên)
        $points = [
            30, 20,    // đỉnh trên
            30, 160,   // bên trái dưới
            65, 125,   // góc trong
            95, 170,   // chân phải dưới
            115, 155,  // chân phải trên
            80, 110,   // góc trong phải
            120, 75,   // cánh phải
        ];
        imagefilledpolygon($img, $points, $mainColor);

        // Viền trắng bên ngoài
        imagepolygon($img, $points, $white);

        // Viền tối bên trong cho có chiều sâu
        $innerPoints = [
            35, 30,
            35, 148,
            67, 118,
            97, 163,
            108, 155,
            78, 112,
            112, 80,
        ];
        imagepolygon($img, $innerPoints, $darkColor);

        // Chữ chú thích tên cursor ở dưới
        $textColor = imagecolorallocate($img, 220, 220, 220);
        $shortName = substr($name, 0, 16);
        $textX = max(5, (int)(($size - strlen($shortName) * 6.5) / 2));
        imagestring($img, 3, $textX, 180, $shortName, $textColor);

        // Lưu file PNG
        ob_start();
        imagepng($img);
        $imageData = ob_get_clean();
        imagedestroy($img);

        Storage::disk('public')->put($path, $imageData);
    }
}
