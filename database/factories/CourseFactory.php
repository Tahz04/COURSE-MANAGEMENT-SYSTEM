<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CourseFactory extends Factory
{
    protected $model = Course::class;

    public function definition(): array
    {
        $titles = [
            'Lập trình Web với Laravel 11',
            'ReactJS cơ bản đến nâng cao',
            'Python cho người mới bắt đầu',
            'Phân tích dữ liệu với Excel và Power BI',
            'Thiết kế UI/UX với Figma',
            'Quản lý dự án Agile & Scrum',
            'Tiếng Anh giao tiếp văn phòng',
            'Digital Marketing tổng thể',
            'Khóa học máy học cơ bản',
            'Kỹ năng thuyết trình chuyên nghiệp',
            'SQL từ Zero đến Hero',
            'Java Spring Boot thực chiến',
            'Frontend với Vue.js',
            'DevOps cơ bản với Docker',
            'Blockchain và NFT',
            'An toàn thông tin mạng',
            'Chụp ảnh và chỉnh sửa ảnh với Photoshop',
            'Kế toán doanh nghiệp nhỏ',
            'Khởi nghiệp và gọi vốn',
            'Tư duy thiết kế sáng tạo'
        ];

        static $index = 0;
        $title = $titles[$index % count($titles)];
        $index++;

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'price' => $this->faker->numberBetween(500000, 3000000),
            'description' => 'Khóa học "' . $title . '" giúp bạn nắm vững kiến thức thực tế, có bài tập và dự án cuối khóa. Phù hợp cho người mới bắt đầu và muốn nâng cao kỹ năng.',
            'image' => 'https://picsum.photos/id/' . $this->faker->numberBetween(1, 100) . '/640/480',
            'status' => $this->faker->randomElement(['draft', 'published']),
            'created_at' => $this->faker->dateTimeBetween('-6 months', 'now'),
            'updated_at' => now(),
        ];
    }
}