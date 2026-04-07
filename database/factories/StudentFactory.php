<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class StudentFactory extends Factory
{
    protected $model = Student::class;

    public function definition(): array
    {
        $firstNames = ['Nguyễn', 'Trần', 'Lê', 'Phạm', 'Hoàng', 'Vũ', 'Đặng', 'Bùi', 'Đỗ', 'Hồ'];
        $middleNames = ['Văn', 'Thị', 'Hữu', 'Minh', 'Thanh', 'Ngọc', 'Quốc', 'Kim', 'Bảo', 'Anh'];
        $lastNames = ['Anh', 'Bình', 'Chi', 'Dũng', 'Hoa', 'Hùng', 'Linh', 'Mai', 'Nam', 'Phúc', 'Quân', 'Thảo', 'Trang', 'Tú', 'Vinh'];

        $fullName = $this->faker->randomElement($firstNames) . ' ' 
                  . $this->faker->randomElement($middleNames) . ' ' 
                  . $this->faker->randomElement($lastNames);
        
        return [
            'name' => $fullName,
            'email' => Str::slug($fullName) . rand(100, 999) . '@example.com', // thêm số ngẫu nhiên để tránh trùng email
            'created_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'updated_at' => now(),
        ];
    }
}