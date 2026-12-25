<?php

namespace App\Support;

class DemoData
{
    public static function movies(): array
    {
        return [
            [
                'id' => 1,
                'slug' => 'inside-out-2',
                'title' => 'Inside Out 2',
                'genre' => 'Hoạt hình, Phiêu lưu',
                'genres' => ['Hoạt hình', 'Phiêu lưu'],
                'duration_minutes' => 96,
                'director' => 'Kelsey Mann',
                'cast' => 'Amy Poehler, Maya Hawke, Kensington Tallman',
                'country' => 'Mỹ',
                'age_rating' => 'P',
                'release_date' => '2026-12-04',
                'poster_url' => 'https://image.tmdb.org/t/p/w500/vpnVM9B6NMmQpWeZvzLvDESb2QY.jpg',
                'backdrop_url' => 'https://image.tmdb.org/t/p/w1280/xg27NrXi7VXCGUr7MG75UqLl6Vg.jpg',
                'logo_url' => 'https://upload.wikimedia.org/wikipedia/commons/1/1c/Inside_Out_2_logo.svg',
                'logo_white' => true,
                'trailer_url' => 'https://www.youtube.com/embed/LEjhY15eCx0',
                'status' => 'now_showing',
                'avg_rating' => 4.8,
                'review_count' => 342,
                'description' => 'Riley bước sang tuổi 13 và trụ sở cảm xúc trong tâm trí cô bé bất ngờ đón thêm những vị khách mới như Lo Âu, Ganh Tị và Xấu Hổ.',
                'formats' => ['2D', 'IMAX'],
            ],
            [
                'id' => 2,
                'slug' => 'du-hanh-lien-sao-tai-khoi-chieu',
                'title' => 'Interstellar: Hố Đen Tử Thần',
                'genre' => 'Khoa học viễn tưởng, Phiêu lưu',
                'genres' => ['Khoa học viễn tưởng', 'Phiêu lưu'],
                'duration_minutes' => 169,
                'director' => 'Christopher Nolan',
                'cast' => 'Matthew McConaughey, Anne Hathaway, Jessica Chastain',
                'country' => 'Mỹ',
                'age_rating' => 'T13',
                'release_date' => '2026-11-28',
                'poster_url' => 'https://image.tmdb.org/t/p/w500/gEU2QniE6E77NI6lCU6MxlNBvIx.jpg',
                'backdrop_url' => 'https://image.tmdb.org/t/p/w1280/xJHokMbljvjADYdit5fK5VQsXEG.jpg',
                'logo_url' => 'https://upload.wikimedia.org/wikipedia/commons/9/9f/Interstellar_film_logo.png',
                'logo_white' => true,
                'trailer_url' => 'https://www.youtube.com/embed/zSWdZVtXT7E',
                'status' => 'now_showing',
                'avg_rating' => 4.9,
                'review_count' => 815,
                'description' => 'Khi Trái Đất dần cạn kiệt sự sống, một nhóm phi hành gia vượt qua lỗ sâu không gian để tìm kiếm hành tinh mới cho nhân loại. Bản tái chiếu chuẩn âm thanh và hình ảnh IMAX.',
                'formats' => ['2D', 'IMAX'],
            ],
            [
                'id' => 3,
                'slug' => 'the-garfield-movie',
                'title' => 'Garfield: Mèo Béo Siêu Quậy',
                'genre' => 'Hoạt hình, Hài hước',
                'genres' => ['Hoạt hình', 'Phiêu lưu'],
                'duration_minutes' => 101,
                'director' => 'Mark Dindal',
                'cast' => 'Chris Pratt, Samuel L. Jackson, Hannah Waddingham',
                'country' => 'Mỹ',
                'age_rating' => 'P',
                'release_date' => '2026-12-01',
                'poster_url' => 'https://image.tmdb.org/t/p/w500/p6AbOJvMQhBmffd0PIv0u8ghWeY.jpg',
                'backdrop_url' => 'https://image.tmdb.org/t/p/w1280/1wP1phHo2CROOqzv7Azs0MT5esU.jpg',
                'logo_url' => 'https://upload.wikimedia.org/wikipedia/commons/8/8c/The_Garfield_Movie_Logo.png',
                'logo_white' => false,
                'trailer_url' => 'https://www.youtube.com/embed/ysz5S6PUM-U',
                'status' => 'now_showing',
                'avg_rating' => 4.5,
                'review_count' => 264,
                'description' => 'Chú mèo lười Garfield bất ngờ tái ngộ người cha thất lạc Vic và bị cuốn vào một phi vụ trộm sữa đầy dở khóc dở cười ngoài thế giới rộng lớn.',
                'formats' => ['2D'],
            ],
            [
                'id' => 4,
                'slug' => 'dune-part-two',
                'title' => 'Dune: Hành Tinh Cát 2',
                'genre' => 'Hành động, Khoa học viễn tưởng',
                'genres' => ['Hành động', 'Khoa học viễn tưởng'],
                'duration_minutes' => 166,
                'director' => 'Denis Villeneuve',
                'cast' => 'Timothée Chalamet, Zendaya, Rebecca Ferguson',
                'country' => 'Mỹ',
                'age_rating' => 'T16',
                'release_date' => '2026-12-06',
                'poster_url' => 'https://image.tmdb.org/t/p/w500/1pdfLvkbY9ohJlCjQH2CZjjYVvJ.jpg',
                'backdrop_url' => 'https://image.tmdb.org/t/p/w1280/xOMo8BRK7PfcJv9JCnx7s5hj0PX.jpg',
                'logo_url' => 'https://upload.wikimedia.org/wikipedia/commons/7/7b/Dune_2021_transparent_logo_%28cropped%29.png',
                'logo_white' => true,
                'trailer_url' => 'https://www.youtube.com/embed/aqz-KE-bpKQ',
                'status' => 'now_showing',
                'avg_rating' => 4.7,
                'review_count' => 419,
                'description' => 'Paul Atreides liên minh với Chani và người Fremen trên hành tinh sa mạc Arrakis để trả thù những kẻ đã hủy diệt gia tộc mình.',
                'formats' => ['2D', '3D'],
            ],
            [
                'id' => 5,
                'slug' => 'a-quiet-place-day-one',
                'title' => 'Vùng Đất Câm Lặng: Ngày Một',
                'genre' => 'Kinh dị, Giật gân',
                'genres' => ['Kinh dị', 'Giật gân'],
                'duration_minutes' => 100,
                'director' => 'Michael Sarnoski',
                'cast' => 'Lupita Nyong\'o, Joseph Quinn, Alex Wolff',
                'country' => 'Mỹ',
                'age_rating' => 'T16',
                'release_date' => '2026-12-05',
                'poster_url' => 'https://image.tmdb.org/t/p/w500/hU42CRk14JuPEdqZG3AWmagiPAP.jpg',
                'backdrop_url' => 'https://image.tmdb.org/t/p/w1280/2RVcJbWFmICRDsVxRI8F5xRmRsK.jpg',
                'logo_url' => null,
                'logo_white' => false,
                'trailer_url' => 'https://www.youtube.com/embed/ysz5S6PUM-U',
                'status' => 'now_showing',
                'avg_rating' => 4.2,
                'review_count' => 158,
                'description' => 'Trở lại ngày đầu tiên khi sinh vật săn mồi theo âm thanh đổ bộ xuống New York, Sam phải tìm cách sống sót giữa thành phố hỗn loạn và im lặng tuyệt đối.',
                'formats' => ['2D'],
            ],
            [
                'id' => 6,
                'slug' => 'bad-boys-ride-or-die',
                'title' => 'Những Gã Trai Hư: Chơi Hay Bị Xơi',
                'genre' => 'Hành động, Hài hước',
                'genres' => ['Hành động'],
                'duration_minutes' => 115,
                'director' => 'Adil El Arbi',
                'cast' => 'Will Smith, Martin Lawrence, Vanessa Hudgens',
                'country' => 'Mỹ',
                'age_rating' => 'T18',
                'release_date' => '2026-12-08',
                'poster_url' => 'https://image.tmdb.org/t/p/w500/oGythE98MYleE6mZlGs5oBGkux1.jpg',
                'backdrop_url' => 'https://image.tmdb.org/t/p/w1280/ga4OLm4qLxPqKLMzjJlqHxVjst3.jpg',
                'logo_url' => null,
                'logo_white' => false,
                'trailer_url' => 'https://www.youtube.com/embed/aqz-KE-bpKQ',
                'status' => 'now_showing',
                'avg_rating' => 4.6,
                'review_count' => 203,
                'description' => 'Bộ đôi thanh tra Mike Lowrey và Marcus Burnett buộc phải chạy trốn để tự minh oan khi vị cảnh sát trưởng quá cố bị vu oan liên quan đến đường dây ma túy.',
                'formats' => ['2D', 'IMAX'],
            ],
            [
                'id' => 7,
                'slug' => 'avatar-lua-va-tro-tan',
                'title' => 'Avatar: Lửa Và Tro Tàn',
                'genre' => 'Khoa học viễn tưởng, Hành động',
                'genres' => ['Khoa học viễn tưởng', 'Hành động'],
                'duration_minutes' => 182,
                'director' => 'James Cameron',
                'cast' => 'Sam Worthington, Zoe Saldaña, Sigourney Weaver',
                'country' => 'Mỹ',
                'age_rating' => 'T13',
                'release_date' => '2026-12-19',
                'poster_url' => 'https://image.tmdb.org/t/p/w500/t6HIqrRAclMCA60NsSmeqe9RmNV.jpg',
                'backdrop_url' => 'https://image.tmdb.org/t/p/w1280/8rpDcsfLJypbO6vREc0547VKqEv.jpg',
                'logo_url' => 'https://upload.wikimedia.org/wikipedia/commons/7/7a/Avatar_The_Way_of_Water.webp',
                'logo_white' => false,
                'trailer_url' => 'https://www.youtube.com/embed/zSWdZVtXT7E',
                'status' => 'coming_soon',
                'avg_rating' => 0,
                'review_count' => 0,
                'description' => 'Gia đình Jake Sully đối mặt với bộ tộc Tro Tàn hung hãn sống tại vùng núi lửa Pandora, mở ra xung đột mới đe dọa sự cân bằng của hành tinh.',
                'formats' => ['2D', '3D', 'IMAX'],
            ],
            [
                'id' => 8,
                'slug' => 'vung-dat-linh-hon-ban-ky-niem',
                'title' => 'Vùng Đất Linh Hồn',
                'genre' => 'Hoạt hình, Phiêu lưu',
                'genres' => ['Hoạt hình', 'Phiêu lưu'],
                'duration_minutes' => 125,
                'director' => 'Hayao Miyazaki',
                'cast' => 'Rumi Hiiragi, Miyu Irino, Mari Natsuki',
                'country' => 'Nhật Bản',
                'age_rating' => 'P',
                'release_date' => '2026-12-25',
                'poster_url' => 'https://image.tmdb.org/t/p/w500/39wmItIWsg5sZMyRUHLkWBcuVCM.jpg',
                'backdrop_url' => 'https://image.tmdb.org/t/p/w1280/m4TUa2ciEWSlk37rOsjiSIvZDXE.jpg',
                'logo_url' => 'https://upload.wikimedia.org/wikipedia/commons/4/4c/Spirited_Away_english_vector_logo.svg',
                'logo_white' => true,
                'trailer_url' => 'https://www.youtube.com/embed/ByXuk9QqQkk',
                'status' => 'coming_soon',
                'avg_rating' => 4.9,
                'review_count' => 612,
                'description' => 'Cô bé Chihiro lạc vào thế giới thần linh và phải làm việc trong nhà tắm công cộng của phù thủy Yubaba để tìm cách giải cứu cha mẹ.',
                'formats' => ['2D'],
            ],
            [
                'id' => 9,
                'slug' => 'oppenheimer',
                'title' => 'Oppenheimer',
                'genre' => 'Lịch sử, Tâm lý',
                'genres' => ['Lịch sử', 'Tâm lý'],
                'duration_minutes' => 180,
                'director' => 'Christopher Nolan',
                'cast' => 'Cillian Murphy, Emily Blunt, Matt Damon, Robert Downey Jr.',
                'country' => 'Mỹ',
                'age_rating' => 'T18',
                'release_date' => '2026-12-03',
                'poster_url' => 'https://image.tmdb.org/t/p/w500/8Gxv8gSFCU0XGDykEGv7zR1n2ua.jpg',
                'backdrop_url' => 'https://image.tmdb.org/t/p/w1280/fm6KqXpk3M2HVveHwCrBSSBaO0V.jpg',
                'logo_url' => 'https://upload.wikimedia.org/wikipedia/commons/a/a0/Oppenheimer_Movie_Logo.svg',
                'logo_white' => true,
                'trailer_url' => 'https://www.youtube.com/embed/uYPbbksJxIg',
                'status' => 'now_showing',
                'avg_rating' => 4.8,
                'review_count' => 720,
                'description' => 'Câu chuyện về nhà vật lý lý thuyết J. Robert Oppenheimer và vai trò của ông trong Dự án Manhattan phát triển bom nguyên tử.',
                'formats' => ['2D', 'IMAX'],
            ],
            [
                'id' => 10,
                'slug' => 'spider-man-across-the-spider-verse',
                'title' => 'Spider-Man: Du Hành Vũ Trụ Nhện',
                'genre' => 'Hoạt hình, Hành động',
                'genres' => ['Hoạt hình', 'Hành động'],
                'duration_minutes' => 140,
                'director' => 'Joaquim Dos Santos',
                'cast' => 'Shameik Moore, Hailee Steinfeld, Oscar Isaac',
                'country' => 'Mỹ',
                'age_rating' => 'T13',
                'release_date' => '2026-12-07',
                'poster_url' => 'https://image.tmdb.org/t/p/w500/8Vt6mWEReuy4Of61Lnj5Xj704m8.jpg',
                'backdrop_url' => 'https://image.tmdb.org/t/p/w1280/4HodYYKEIsGOdinkGi2Ucz6X9i0.jpg',
                'logo_url' => 'https://upload.wikimedia.org/wikipedia/commons/8/8b/Spider-Man_Across_the_Spider-Verse_logo.webp',
                'logo_white' => false,
                'trailer_url' => 'https://www.youtube.com/embed/cqGjhVJWtEg',
                'status' => 'now_showing',
                'avg_rating' => 4.8,
                'review_count' => 540,
                'description' => 'Miles Morales du hành xuyên đa vũ trụ và chạm trán đội quân Người Nhện có nhiệm vụ bảo vệ trật tự của các dòng thời gian.',
                'formats' => ['2D', 'IMAX'],
            ],
        ];
    }

    public static function castMembers(): array
    {
        return [
            ['name' => 'Timothée Chalamet', 'role' => 'Diễn viên chính', 'photo' => 'https://image.tmdb.org/t/p/w185/BE2sdjpgsa2rNTFa66f7upkaOP.jpg'],
            ['name' => 'Rebecca Ferguson', 'role' => 'Diễn viên chính', 'photo' => 'https://image.tmdb.org/t/p/w185/lJloTOheuQSirSLXNA3JHsrMNfH.jpg'],
            ['name' => 'Cillian Murphy', 'role' => 'Diễn viên', 'photo' => 'https://image.tmdb.org/t/p/w185/dm6V24NjjvjMiCtbMkc8Y2WPm2e.jpg'],
            ['name' => 'Matt Damon', 'role' => 'Diễn viên', 'photo' => 'https://image.tmdb.org/t/p/w185/At3JgvaNeEN4Z4ESKlhhes85Xo3.jpg'],
            ['name' => 'Emily Blunt', 'role' => 'Diễn viên', 'photo' => 'https://image.tmdb.org/t/p/w185/5nCSG5TL1bP1geD8aaBfaLnLLCD.jpg'],
            ['name' => 'Robert Downey Jr.', 'role' => 'Diễn viên', 'photo' => 'https://image.tmdb.org/t/p/w185/5qHNjhtjMD4YWH3UP0rm4tKwxCL.jpg'],
        ];
    }

    public static function findMovie(string $slug): array
    {
        foreach (self::movies() as $movie) {
            if ($movie['slug'] === $slug) {
                return $movie;
            }
        }

        return self::movies()[0];
    }

    public static function cinemas(): array
    {
        return [
            [
                'id' => 1,
                'name' => 'PTFilm Nguyễn Du',
                'address' => '116 Nguyễn Du, Quận 1, TP. Hồ Chí Minh',
                'city' => 'TP. Hồ Chí Minh',
                'phone' => '028 3822 1188',
                'rooms_count' => 5,
                'rooms' => [
                    ['id' => 101, 'name' => 'Phòng 01', 'room_type' => '2D', 'total_rows' => 8, 'total_cols' => 12],
                    ['id' => 102, 'name' => 'Phòng 02', 'room_type' => '2D', 'total_rows' => 8, 'total_cols' => 12],
                    ['id' => 103, 'name' => 'Phòng IMAX 01', 'room_type' => 'IMAX', 'total_rows' => 8, 'total_cols' => 12],
                ],
            ],
            [
                'id' => 2,
                'name' => 'PTFilm Landmark',
                'address' => '720A Điện Biên Phủ, Bình Thạnh, TP. Hồ Chí Minh',
                'city' => 'TP. Hồ Chí Minh',
                'phone' => '028 3636 2299',
                'rooms_count' => 6,
                'rooms' => [
                    ['id' => 201, 'name' => 'Phòng 01', 'room_type' => '2D', 'total_rows' => 8, 'total_cols' => 12],
                    ['id' => 202, 'name' => 'Phòng 3D 01', 'room_type' => '3D', 'total_rows' => 8, 'total_cols' => 12],
                    ['id' => 203, 'name' => 'Phòng IMAX', 'room_type' => 'IMAX', 'total_rows' => 8, 'total_cols' => 12],
                ],
            ],
            [
                'id' => 3,
                'name' => 'PTFilm Bà Triệu',
                'address' => '191 Bà Triệu, Hai Bà Trưng, Hà Nội',
                'city' => 'Hà Nội',
                'phone' => '024 3974 3355',
                'rooms_count' => 4,
                'rooms' => [
                    ['id' => 301, 'name' => 'Phòng 01', 'room_type' => '2D', 'total_rows' => 8, 'total_cols' => 12],
                    ['id' => 302, 'name' => 'Phòng 02', 'room_type' => '3D', 'total_rows' => 8, 'total_cols' => 12],
                ],
            ],
        ];
    }

    public static function showtimes(): array
    {
        return [
            [
                'id' => 1001,
                'movie_id' => 1,
                'movie_title' => 'Inside Out 2',
                'movie_slug' => 'inside-out-2',
                'movie_poster' => 'https://image.tmdb.org/t/p/w500/vpnVM9B6NMmQpWeZvzLvDESb2QY.jpg',
                'duration_minutes' => 96,
                'age_rating' => 'P',
                'cinema_id' => 1,
                'cinema_name' => 'PTFilm Nguyễn Du',
                'room_id' => 103,
                'room_name' => 'Phòng IMAX 01',
                'room_type' => 'IMAX',
                'show_date' => '2026-12-10',
                'start_time' => '20:30',
                'end_time' => '22:06',
                'status' => 'scheduled',
                'prices' => ['standard' => 85000, 'vip' => 110000, 'couple' => 220000],
                'booked_count' => 14,
                'total_seats' => 90,
            ],
            [
                'id' => 1002,
                'movie_id' => 1,
                'movie_title' => 'Địa Đạo: Mặt Trời Trong Bóng Tối',
                'movie_slug' => 'dia-dao-mat-troi-trong-bong-toi',
                'movie_poster' => 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?auto=format&fit=crop&w=600&q=80',
                'age_rating' => 'T16',
                'cinema_id' => 1,
                'cinema_name' => 'PTFilm Nguyễn Du',
                'room_id' => 101,
                'room_name' => 'Phòng 01',
                'room_type' => '2D',
                'show_date' => '2026-12-10',
                'start_time' => '21:15',
                'end_time' => '23:23',
                'status' => 'scheduled',
                'prices' => ['standard' => 75000, 'vip' => 95000, 'couple' => 190000],
                'booked_count' => 18,
                'total_seats' => 90,
            ],
            [
                'id' => 1003,
                'movie_id' => 2,
                'movie_title' => 'Interstellar: Hố Đen Tử Thần',
                'movie_slug' => 'du-hanh-lien-sao-tai-khoi-chieu',
                'movie_poster' => 'https://images.unsplash.com/photo-1446776811953-b23d57bd21aa?auto=format&fit=crop&w=600&q=80',
                'age_rating' => 'T13',
                'cinema_id' => 2,
                'cinema_name' => 'PTFilm Landmark',
                'room_id' => 203,
                'room_name' => 'Phòng IMAX',
                'room_type' => 'IMAX',
                'show_date' => '2026-12-10',
                'start_time' => '20:00',
                'end_time' => '22:49',
                'status' => 'scheduled',
                'prices' => ['standard' => 95000, 'vip' => 125000, 'couple' => 250000],
                'booked_count' => 62,
                'total_seats' => 90,
            ],
            [
                'id' => 1004,
                'movie_id' => 3,
                'movie_title' => 'Lật Mặt 8: Vòng Tay Nắng',
                'movie_slug' => 'lat-mat-8-vong-tay-nang',
                'movie_poster' => 'https://images.unsplash.com/photo-1517604931442-7e0c8ed2963c?auto=format&fit=crop&w=600&q=80',
                'age_rating' => 'T13',
                'cinema_id' => 2,
                'cinema_name' => 'PTFilm Landmark',
                'room_id' => 201,
                'room_name' => 'Phòng 01',
                'room_type' => '2D',
                'show_date' => '2026-12-10',
                'start_time' => '18:15',
                'end_time' => '20:30',
                'status' => 'scheduled',
                'prices' => ['standard' => 75000, 'vip' => 95000, 'couple' => 190000],
                'booked_count' => 45,
                'total_seats' => 90,
            ],
            [
                'id' => 1005,
                'movie_id' => 4,
                'movie_title' => 'Conan: Dư Ảnh Của Độc Nhãn',
                'movie_slug' => 'tham-tu-lung-danh-conan-du-anh',
                'movie_poster' => 'https://images.unsplash.com/photo-1578632767115-351597cf2477?auto=format&fit=crop&w=600&q=80',
                'age_rating' => 'P',
                'cinema_id' => 3,
                'cinema_name' => 'PTFilm Bà Triệu',
                'room_id' => 301,
                'room_name' => 'Phòng 01',
                'room_type' => '2D',
                'show_date' => '2026-12-11',
                'start_time' => '14:30',
                'end_time' => '16:20',
                'status' => 'scheduled',
                'prices' => ['standard' => 70000, 'vip' => 90000, 'couple' => 180000],
                'booked_count' => 27,
                'total_seats' => 90,
            ],
            [
                'id' => 1006,
                'movie_id' => 5,
                'movie_title' => 'Ngôi Nhà Bên Vực Thẳm',
                'movie_slug' => 'ngoi-nha-ben-vuc-tham',
                'movie_poster' => 'https://images.unsplash.com/photo-1509248961158-e54f6934749c?auto=format&fit=crop&w=600&q=80',
                'age_rating' => 'T18',
                'cinema_id' => 1,
                'cinema_name' => 'PTFilm Nguyễn Du',
                'room_id' => 102,
                'room_name' => 'Phòng 02',
                'room_type' => '2D',
                'show_date' => '2026-12-10',
                'start_time' => '22:00',
                'end_time' => '23:44',
                'status' => 'cancelled',
                'prices' => ['standard' => 75000, 'vip' => 95000, 'couple' => 190000],
                'booked_count' => 0,
                'total_seats' => 90,
            ],
        ];
    }

    public static function findShowtime(int $id): array
    {
        foreach (self::showtimes() as $showtime) {
            if ($showtime['id'] === $id) {
                return $showtime;
            }
        }

        return self::showtimes()[0];
    }

    public static function seatMap(): array
    {
        $rows = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];
        $booked = ['C5', 'C6', 'D5', 'D6', 'D7', 'E4', 'E5', 'E6', 'E7', 'F6', 'F7', 'H3'];
        $holding = ['E8', 'E9'];
        $broken = ['B11', 'G2'];

        $grid = [];
        foreach ($rows as $row) {
            $cols = $row === 'H' ? 6 : 12;
            $rowSeats = [];
            for ($c = 1; $c <= $cols; $c++) {
                $code = $row . $c;
                $type = 'standard';
                if (in_array($row, ['D', 'E', 'F', 'G'], true)) {
                    $type = 'vip';
                } elseif ($row === 'H') {
                    $type = 'couple';
                }

                $status = 'available';
                if (in_array($code, $broken, true)) {
                    $status = 'broken';
                } elseif (in_array($code, $booked, true)) {
                    $status = 'booked';
                } elseif (in_array($code, $holding, true)) {
                    $status = 'holding';
                }

                $rowSeats[] = [
                    'code' => $code,
                    'row' => $row,
                    'col' => $c,
                    'seat_type' => $type,
                    'status' => $status,
                ];
            }
            $grid[] = [
                'row' => $row,
                'seats' => $rowSeats,
            ];
        }

        return $grid;
    }

    public static function combos(): array
    {
        return [
            [
                'id' => 1,
                'name' => 'Combo Solo',
                'description' => '1 Bắp lớn vị bơ/phô mai + 1 Nước ngọt cỡ lớn',
                'price' => 79000,
                'image_url' => 'https://images.unsplash.com/photo-1585647347483-22b66260dfff?auto=format&fit=crop&w=400&q=80',
                'status' => 'active',
            ],
            [
                'id' => 2,
                'name' => 'Combo Couple',
                'description' => '1 Bắp lớn 2 vị + 2 Nước ngọt cỡ lớn',
                'price' => 115000,
                'image_url' => 'https://images.unsplash.com/photo-1578849278619-e73505e9610f?auto=format&fit=crop&w=400&q=80',
                'status' => 'active',
            ],
            [
                'id' => 3,
                'name' => 'Combo Family',
                'description' => '2 Bắp lớn + 4 Nước ngọt + 1 Snack khoai tây',
                'price' => 199000,
                'image_url' => 'https://images.unsplash.com/photo-1505686994434-e3cc5abf1330?auto=format&fit=crop&w=400&q=80',
                'status' => 'active',
            ],
            [
                'id' => 4,
                'name' => 'Nước Suối / Trà Đào',
                'description' => '1 Ly trà đào cam sả hoặc nước suối ướp lạnh',
                'price' => 39000,
                'image_url' => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?auto=format&fit=crop&w=400&q=80',
                'status' => 'active',
            ],
        ];
    }

    public static function promotions(): array
    {
        return [
            [
                'id' => 1,
                'code' => 'PTFILM20',
                'name' => 'Giảm 20% cuối tuần',
                'discount_type' => 'percent',
                'discount_value' => 20,
                'min_order_amount' => 150000,
                'start_date' => '2026-12-01',
                'end_date' => '2026-12-31',
                'usage_limit' => 500,
                'used_count' => 184,
                'status' => 'active',
            ],
            [
                'id' => 2,
                'code' => 'VIP50K',
                'name' => 'Giảm 50.000đ đơn từ 250K',
                'discount_type' => 'fixed',
                'discount_value' => 50000,
                'min_order_amount' => 250000,
                'start_date' => '2026-12-01',
                'end_date' => '2026-12-31',
                'usage_limit' => 200,
                'used_count' => 92,
                'status' => 'active',
            ],
            [
                'id' => 3,
                'code' => 'NEW30K',
                'name' => 'Ưu đãi thành viên mới',
                'discount_type' => 'fixed',
                'discount_value' => 30000,
                'min_order_amount' => 100000,
                'start_date' => '2026-11-15',
                'end_date' => '2026-12-25',
                'usage_limit' => 1000,
                'used_count' => 610,
                'status' => 'active',
            ],
        ];
    }

    public static function bookings(): array
    {
        return [
            [
                'id' => 1,
                'booking_code' => 'PTF-261210-8841',
                'qr_token' => 'QR-PTF-8841-VALID',
                'customer_name' => 'Nguyễn Minh Khôi',
                'customer_email' => 'khoi.nguyen@gmail.com',
                'customer_phone' => '0909 441 288',
                'movie_title' => 'Địa Đạo: Mặt Trời Trong Bóng Tối',
                'cinema_name' => 'PTFilm Nguyễn Du',
                'room_name' => 'Phòng IMAX 01',
                'show_date' => '2026-12-10',
                'start_time' => '19:30',
                'seats' => ['F4', 'F5'],
                'combos' => [['name' => 'Combo Couple', 'qty' => 1, 'price' => 115000]],
                'seat_total' => 220000,
                'combo_total' => 115000,
                'discount_amount' => 50000,
                'final_amount' => 285000,
                'payment_method' => 'qr_bank',
                'status' => 'paid',
                'created_at' => '2026-12-10 14:12',
            ],
            [
                'id' => 2,
                'booking_code' => 'PTF-261209-7720',
                'qr_token' => 'QR-PTF-7720-USED',
                'customer_name' => 'Nguyễn Minh Khôi',
                'customer_email' => 'khoi.nguyen@gmail.com',
                'customer_phone' => '0909 441 288',
                'movie_title' => 'Interstellar: Hố Đen Tử Thần',
                'cinema_name' => 'PTFilm Landmark',
                'room_name' => 'Phòng IMAX',
                'show_date' => '2026-12-09',
                'start_time' => '20:00',
                'seats' => ['E6', 'E7'],
                'combos' => [['name' => 'Combo Solo', 'qty' => 1, 'price' => 79000]],
                'seat_total' => 250000,
                'combo_total' => 79000,
                'discount_amount' => 0,
                'final_amount' => 329000,
                'payment_method' => 'ewallet',
                'status' => 'checked_in',
                'created_at' => '2026-12-09 16:40',
            ],
            [
                'id' => 3,
                'booking_code' => 'PTF-261210-9012',
                'qr_token' => 'QR-PTF-9012-PEND',
                'customer_name' => 'Trần Thảo Vy',
                'customer_email' => 'vy.tran@gmail.com',
                'customer_phone' => '0912 883 102',
                'movie_title' => 'Lật Mặt 8: Vòng Tay Nắng',
                'cinema_name' => 'PTFilm Landmark',
                'room_name' => 'Phòng 01',
                'show_date' => '2026-12-10',
                'start_time' => '18:15',
                'seats' => ['D8', 'D9'],
                'combos' => [],
                'seat_total' => 190000,
                'combo_total' => 0,
                'discount_amount' => 30000,
                'final_amount' => 160000,
                'payment_method' => 'bank_card',
                'status' => 'refund_pending',
                'created_at' => '2026-12-10 10:05',
            ],
            [
                'id' => 4,
                'booking_code' => 'PTF-261208-6503',
                'qr_token' => 'QR-PTF-6503-CANC',
                'customer_name' => 'Lê Quốc Bảo',
                'customer_email' => 'bao.le@gmail.com',
                'customer_phone' => '0988 102 394',
                'movie_title' => 'Conan: Dư Ảnh Của Độc Nhãn',
                'cinema_name' => 'PTFilm Bà Triệu',
                'room_name' => 'Phòng 01',
                'show_date' => '2026-12-08',
                'start_time' => '15:00',
                'seats' => ['B4'],
                'combos' => [],
                'seat_total' => 70000,
                'combo_total' => 0,
                'discount_amount' => 0,
                'final_amount' => 70000,
                'payment_method' => 'ewallet',
                'status' => 'refunded',
                'created_at' => '2026-12-07 20:18',
            ],
        ];
    }

    public static function refundRequests(): array
    {
        return [
            [
                'id' => 1,
                'booking_code' => 'PTF-261210-9012',
                'customer_name' => 'Trần Thảo Vy',
                'movie_title' => 'Lật Mặt 8: Vòng Tay Nắng',
                'showtime' => '10/12/2026 · 18:15',
                'refund_amount' => 160000,
                'reason' => 'Có việc đột xuất không thể đến rạp đúng giờ chiếu.',
                'status' => 'pending',
                'requested_at' => '2026-12-10 13:20',
            ],
            [
                'id' => 2,
                'booking_code' => 'PTF-261210-8930',
                'customer_name' => 'Phạm Hoàng Nam',
                'movie_title' => 'F1: Giới Hạn Tốc Độ',
                'showtime' => '11/12/2026 · 20:30',
                'refund_amount' => 240000,
                'reason' => 'Đặt nhầm cụm rạp, muốn hủy để đặt lại tại PTFilm Nguyễn Du.',
                'status' => 'pending',
                'requested_at' => '2026-12-10 14:45',
            ],
            [
                'id' => 3,
                'booking_code' => 'PTF-261208-6503',
                'customer_name' => 'Lê Quốc Bảo',
                'movie_title' => 'Conan: Dư Ảnh Của Độc Nhãn',
                'showtime' => '08/12/2026 · 15:00',
                'refund_amount' => 70000,
                'reason' => 'Thay đổi kế hoạch cá nhân.',
                'status' => 'approved',
                'requested_at' => '2026-12-08 09:10',
            ],
        ];
    }

    public static function reviews(): array
    {
        return [
            [
                'id' => 1,
                'user_name' => 'Nguyễn Minh Khôi',
                'is_mine' => true,
                'rating' => 5,
                'comment' => 'Hình ảnh đẹp, nhịp phim duyên dáng và chạm đúng cảm xúc tuổi trưởng thành. Xem bản IMAX rất đã.',
                'created_at' => '09/12/2026',
            ],
            [
                'id' => 2,
                'user_name' => 'Đặng Thu Hà',
                'is_mine' => false,
                'rating' => 5,
                'comment' => 'Diễn xuất đồng đều, không bị sến. Rạp PTFilm Nguyễn Du ghế ngồi thoải mái, màn hình rõ.',
                'created_at' => '08/12/2026',
            ],
            [
                'id' => 3,
                'user_name' => 'Vũ Quang Huy',
                'is_mine' => false,
                'rating' => 4,
                'comment' => 'Đoạn giữa hơi chậm một chút nhưng phần kết rất ấn tượng.',
                'created_at' => '07/12/2026',
            ],
        ];
    }

    public static function revenueStats(): array
    {
        return [
            'kpis' => [
                'monthly_revenue' => 482650000,
                'tickets_sold' => 4218,
                'active_movies' => 6,
                'pending_refunds' => 2,
            ],
            'daily_labels' => ['04/12', '05/12', '06/12', '07/12', '08/12', '09/12', '10/12'],
            'daily_values' => [48.5, 62.1, 88.4, 94.2, 51.0, 59.8, 78.6],
            'monthly_labels' => ['T7', 'T8', 'T9', 'T10', 'T11', 'T12'],
            'monthly_values' => [310, 345, 298, 390, 428, 482.6],
            'by_movie' => [
                ['title' => 'Địa Đạo: Mặt Trời Trong Bóng Tối', 'tickets' => 1420, 'revenue' => 168400000, 'occupancy' => 84],
                ['title' => 'Interstellar: Hố Đen Tử Thần', 'tickets' => 1085, 'revenue' => 141250000, 'occupancy' => 79],
                ['title' => 'Conan: Dư Ảnh Của Độc Nhãn', 'tickets' => 760, 'revenue' => 72800000, 'occupancy' => 71],
                ['title' => 'Lật Mặt 8: Vòng Tay Nắng', 'tickets' => 590, 'revenue' => 61400000, 'occupancy' => 66],
                ['title' => 'F1: Giới Hạn Tốc Độ', 'tickets' => 363, 'revenue' => 38800000, 'occupancy' => 58],
            ],
            'by_cinema' => [
                ['name' => 'PTFilm Nguyễn Du', 'city' => 'TP. Hồ Chí Minh', 'tickets' => 1890, 'revenue' => 218500000],
                ['name' => 'PTFilm Landmark', 'city' => 'TP. Hồ Chí Minh', 'tickets' => 1510, 'revenue' => 176900000],
                ['name' => 'PTFilm Bà Triệu', 'city' => 'Hà Nội', 'tickets' => 818, 'revenue' => 87250000],
            ],
        ];
    }
}
