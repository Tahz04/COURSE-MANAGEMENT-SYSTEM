<?php

namespace Database\Factories;

use App\Models\Lesson;
use Illuminate\Database\Eloquent\Factories\Factory;

class LessonFactory extends Factory
{
    protected $model = Lesson::class;

    public function definition(): array
    {
        $topics = [
            'Giới thiệu tổng quan',
            'Cài đặt môi trường',
            'Cú pháp cơ bản',
            'Hàm và mảng',
            'Làm việc với cơ sở dữ liệu',
            'Xây dựng giao diện',
            'Xử lý form và xác thực',
            'API và kết nối',
            'Triển khai lên server',
            'Tối ưu hiệu suất'
        ];
        return [
            'title' => 'Bài ' . $this->faker->numberBetween(1, 20) . ': ' . $this->faker->randomElement($topics),
            'content' => 'Nội dung bài học chi tiết về ' . $this->faker->randomElement($topics) . '. Học viên sẽ thực hành qua ví dụ cụ thể và bài tập về nhà.',
            'video_url' => 'https://www.youtube.com/embed/' . $this->faker->lexify('???????????'),
            'order' => $this->faker->numberBetween(1, 20),
            'created_at' => $this->faker->dateTimeBetween('-3 months', 'now'),
            'updated_at' => now(),
        ];
    }
}