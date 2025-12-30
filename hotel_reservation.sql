-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 22 Des 2025 pada 16.40
-- Versi server: 8.4.3
-- Versi PHP: 8.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `hotel_reservation`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `excerpt` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `featured_image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `images` json DEFAULT NULL,
  `author` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `views` int NOT NULL DEFAULT '0',
  `is_published` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `published_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `blogs`
--

INSERT INTO `blogs` (`id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `images`, `author`, `category`, `views`, `is_published`, `created_at`, `updated_at`, `published_at`) VALUES
(1, 'Exploring Jakarta Cathedral: A Historical Gem', 'exploring-jakarta-cathedral-historical-gem', 'Discover the stunning architecture and rich history of Jakarta Cathedral, one of the most beautiful churches in Southeast Asia.', '<p>Jakarta Cathedral, officially known as the Cathedral of Our Lady of the Assumption, is a magnificent example of neo-Gothic architecture located in the heart of Jakarta. Built in 1901, this stunning cathedral has served as a place of worship and a historical landmark for over a century.</p>\n\n                <h3>A Marvel of Architecture</h3>\n                <p>The cathedral\'s towering spires and intricate stone carvings make it one of the most photographed landmarks in Jakarta. The building combines European Gothic elements with local influences, creating a unique architectural style that reflects Jakarta\'s colonial past.</p>\n\n                <h3>Historical Significance</h3>\n                <p>Built during the Dutch colonial period, the cathedral has witnessed many important historical events in Indonesia\'s history. It has served as a place of refuge during times of political unrest and continues to be an important religious and cultural center.</p>\n\n                <h3>Visiting Tips</h3>\n                <ul>\n                    <li>Best time to visit: Weekdays, early morning or late afternoon</li>\n                    <li>Dress code: Modest clothing required</li>\n                    <li>Photography: Allowed in designated areas</li>\n                    <li>Location: Just a 15-minute walk from our hotel</li>\n                </ul>\n\n                <p>Located just a short distance from our hotel, Jakarta Cathedral is perfect for a peaceful morning stroll or an afternoon of reflection. Don\'t miss the beautiful stained glass windows and the serene courtyard garden.</p>', 'https://images.unsplash.com/photo-1469474968028-56623f02e42e?w=800&h=600&fit=crop', '[\"https://images.unsplash.com/photo-1469474968028-56623f02e42e?w=800&h=600&fit=crop\", \"https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800&h=600&fit=crop\", \"https://images.unsplash.com/photo-1549144511-f099e773c147?w=800&h=600&fit=crop\"]', 'Luxury Hotel Travel Team', 'Historical Sites', 245, 1, '2025-12-22 08:42:54', '2025-12-22 08:42:54', '2025-12-17 08:42:54'),
(2, 'Monas: Symbol of Indonesian Independence', 'monas-symbol-indonesian-independence', 'Climb to the top of Jakarta\'s iconic Monas monument for breathtaking views and learn about Indonesia\'s struggle for independence.', '<p>The National Monument (Monas) is Jakarta\'s most recognizable landmark and a powerful symbol of Indonesian independence. Standing at 132 meters tall, this obelisk-shaped monument offers panoramic views of the city and houses a museum dedicated to Indonesia\'s independence struggle.</p>\n\n                <h3>The Monument\'s Design</h3>\n                <p>Designed by Indonesian architects, Monas represents the philosophy of Lingga and Yoni, symbolizing the balance between male and female energies. The monument is topped with a flame coated in 35 kg of gold, representing the eternal flame of independence.</p>\n\n                <h3>Museum and Exhibits</h3>\n                <p>Inside the base of the monument, visitors can explore dioramas depicting Indonesia\'s independence struggle, from the early nationalist movements to the proclamation of independence in 1945. The exhibits provide valuable insights into the country\'s history.</p>\n\n                <h3>Visiting Information</h3>\n                <ul>\n                    <li>Height: 132 meters (433 feet)</li>\n                    <li>Elevator access to observation deck</li>\n                    <li>Museum entrance fee: Very affordable</li>\n                    <li>Best views: Early morning or sunset</li>\n                    <li>Distance from hotel: 20-minute drive</li>\n                </ul>\n\n                <p>Monas is not just a monument; it\'s a journey through Indonesia\'s history. The observation deck offers stunning 360-degree views of Jakarta, making it a must-visit destination during your stay.</p>', 'https://images.unsplash.com/photo-1582515073490-39981397c445?w=800&h=600&fit=crop', '[\"https://images.unsplash.com/photo-1582515073490-39981397c445?w=800&h=600&fit=crop\", \"https://images.unsplash.com/photo-1552832230-c0197dd311b5?w=800&h=600&fit=crop\", \"https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=800&h=600&fit=crop\"]', 'Luxury Hotel Travel Team', 'Landmarks', 312, 1, '2025-12-22 08:42:54', '2025-12-22 08:42:54', '2025-12-19 08:42:54'),
(3, 'Jakarta Cathedral: Gothic Beauty in the Tropics', 'jakarta-cathedral-gothic-beauty-tropics', 'Marvel at the stunning neo-Gothic architecture of Jakarta Cathedral, a peaceful oasis in the bustling city center.', '<p>Jakarta Cathedral stands as a testament to the city\'s colonial heritage and architectural diversity. This magnificent neo-Gothic church, built in 1901, features intricate stone carvings, towering spires, and beautiful stained glass windows that create a serene atmosphere amidst the urban bustle.</p>\n\n                <h3>Architectural Marvel</h3>\n                <p>The cathedral\'s design combines European Gothic elements with tropical adaptations, including ventilation systems suitable for Jakarta\'s climate. The twin spires reach 60 meters into the sky, making it one of the tallest churches in Southeast Asia.</p>\n\n                <h3>Interior Beauty</h3>\n                <p>Inside, visitors are greeted by stunning stained glass windows depicting biblical scenes, ornate wooden carvings, and a peaceful nave that can accommodate over 1,000 worshippers. The cathedral\'s pipe organ, imported from Germany, provides beautiful music during services.</p>\n\n                <h3>What to See</h3>\n                <ul>\n                    <li>Beautiful stained glass windows</li>\n                    <li>Ornate altar and religious artifacts</li>\n                    <li>Serene courtyard garden</li>\n                    <li>Colonial-era architecture</li>\n                    <li>Regular organ concerts</li>\n                </ul>\n\n                <p>Just a 15-minute walk from our hotel, Jakarta Cathedral offers a perfect opportunity for quiet reflection and architectural appreciation. Whether you\'re religious or simply love beautiful buildings, this cathedral is a must-visit.</p>', 'https://images.unsplash.com/photo-1469474968028-56623f02e42e?w=800&h=600&fit=crop', '[\"https://images.unsplash.com/photo-1469474968028-56623f02e42e?w=800&h=600&fit=crop\", \"https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800&h=600&fit=crop\", \"https://images.unsplash.com/photo-1549144511-f099e773c147?w=800&h=600&fit=crop\"]', 'Luxury Hotel Travel Team', 'Religious Sites', 190, 1, '2025-12-22 08:42:54', '2025-12-22 08:43:36', '2025-12-15 08:42:54'),
(4, 'Istiqlal Mosque: Modern Islamic Architecture', 'istiqlal-mosque-modern-islamic-architecture', 'Visit Indonesia\'s largest mosque and witness the harmonious blend of Islamic and modern architectural elements.', '<p>The Istiqlal Mosque is a masterpiece of modern Islamic architecture and Indonesia\'s largest mosque, capable of accommodating over 120,000 worshippers. Located next to Jakarta Cathedral, it symbolizes the country\'s commitment to religious harmony and architectural innovation.</p>\n\n                <h3>Architectural Innovation</h3>\n                <p>Designed by Indonesian architect Frederich Silaban, the mosque features a unique dome supported by 12 pillars, representing the 12 Islamic months. The building combines traditional Islamic elements with modern construction techniques, creating a space that is both spiritually uplifting and functionally excellent.</p>\n\n                <h3>Interior Features</h3>\n                <p>The prayer hall is adorned with beautiful calligraphy, intricate geometric patterns, and modern lighting that enhances the spiritual atmosphere. The mosque also houses a library, conference rooms, and facilities for Islamic education.</p>\n\n                <h3>Visiting Guidelines</h3>\n                <ul>\n                    <li>Modest dress required for all visitors</li>\n                    <li>Shoes must be removed in prayer areas</li>\n                    <li>Photography allowed in designated areas</li>\n                    <li>Free entry for all visitors</li>\n                    <li>Open to non-Muslims during non-prayer times</li>\n                </ul>\n\n                <p>The Istiqlal Mosque stands as a symbol of Indonesia\'s Islamic heritage and architectural prowess. Its proximity to Jakarta Cathedral also represents the country\'s tradition of religious tolerance and harmony.</p>', 'https://images.unsplash.com/photo-1584551246679-0daf3d275d0f?w=800&h=600&fit=crop', '[\"https://images.unsplash.com/photo-1584551246679-0daf3d275d0f?w=800&h=600&fit=crop\", \"https://images.unsplash.com/photo-1591604129939-f1efa4d9f7fa?w=800&h=600&fit=crop\", \"https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=800&h=600&fit=crop\"]', 'Luxury Hotel Travel Team', 'Religious Sites', 267, 1, '2025-12-22 08:42:54', '2025-12-22 08:42:54', '2025-12-18 08:42:54'),
(5, 'Taman Mini Indonesia Indah: Cultural Journey', 'taman-mini-indonesia-indah-cultural-journey', 'Explore Indonesia\'s diverse cultures at Taman Mini, where each province has its own traditional house and cultural exhibits.', '<p>Taman Mini Indonesia Indah (Beautiful Indonesia Miniature Park) is a unique cultural park that showcases the diversity of Indonesia\'s 34 provinces through traditional architecture, cultural performances, and educational exhibits. This 100-hectare park offers visitors a comprehensive journey through Indonesia\'s rich cultural heritage.</p>\n\n                <h3>Provincial Pavilions</h3>\n                <p>Each province has its own pavilion featuring traditional houses, museums, and cultural exhibits. From the distinctive Minangkabau houses of West Sumatra to the towering Dayak longhouses of Kalimantan, visitors can experience the architectural diversity of the archipelago.</p>\n\n                <h3>Cultural Performances</h3>\n                <p>The park regularly hosts traditional dance performances, music shows, and cultural demonstrations from different regions. The open-air theater can accommodate thousands of visitors for major performances and festivals.</p>\n\n                <h3>What to Experience</h3>\n                <ul>\n                    <li>Traditional houses from each province</li>\n                    <li>Cultural museums and exhibits</li>\n                    <li>Regular dance and music performances</li>\n                    <li>Beautiful gardens and recreational areas</li>\n                    <li>Educational tours for students</li>\n                    <li>Photography opportunities</li>\n                </ul>\n\n                <p>Taman Mini offers a comprehensive introduction to Indonesia\'s cultural diversity in one location. It\'s perfect for visitors who want to understand the country\'s rich heritage and regional differences. The park is about a 45-minute drive from our hotel, making it an excellent day trip destination.</p>', 'https://images.unsplash.com/photo-1582515073490-39981397c445?w=800&h=600&fit=crop', '[\"https://images.unsplash.com/photo-1582515073490-39981397c445?w=800&h=600&fit=crop\", \"https://images.unsplash.com/photo-1552832230-c0197dd311b5?w=800&h=600&fit=crop\", \"https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=800&h=600&fit=crop\"]', 'Luxury Hotel Travel Team', 'Cultural Sites', 198, 1, '2025-12-22 08:42:54', '2025-12-22 08:42:54', '2025-12-16 08:42:54'),
(6, 'Jakarta Cathedral Gardens: Urban Oasis', 'jakarta-cathedral-gardens-urban-oasis', 'Find peace and tranquility in the beautiful gardens surrounding Jakarta Cathedral, perfect for a relaxing stroll.', '<p>The gardens surrounding Jakarta Cathedral offer a peaceful retreat from the bustling streets of Jakarta. These beautifully maintained gardens provide a serene environment for reflection, photography, and quiet contemplation amidst the city\'s urban landscape.</p>\n\n                <h3>Garden Features</h3>\n                <p>The cathedral gardens feature well-manicured lawns, shaded walkways, and beautiful flower beds. Ancient trees provide natural shade, creating cool spots perfect for resting during hot Jakarta days. The gardens also include decorative fountains and statues that add to the peaceful atmosphere.</p>\n\n                <h3>Perfect for Photography</h3>\n                <p>Photography enthusiasts will love the gardens\' picturesque settings. The combination of Gothic architecture and tropical greenery creates stunning visual compositions. The gardens are particularly beautiful during sunrise and sunset when the lighting creates dramatic effects.</p>\n\n                <h3>Visitor Experience</h3>\n                <ul>\n                    <li>Free entry to gardens</li>\n                    <li>Peaceful walking paths</li>\n                    <li>Photography-friendly locations</li>\n                    <li>Shaded seating areas</li>\n                    <li>Beautiful floral displays</li>\n                    <li>Quiet reflection spots</li>\n                </ul>\n\n                <p>The Jakarta Cathedral gardens offer a perfect blend of natural beauty and architectural splendor. Whether you\'re looking for a quiet moment of reflection or simply want to enjoy some beautiful scenery, these gardens provide an ideal escape from the city\'s hustle and bustle.</p>', 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=800&h=600&fit=crop', '[\"https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=800&h=600&fit=crop\", \"https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800&h=600&fit=crop\", \"https://images.unsplash.com/photo-1549144511-f099e773c147?w=800&h=600&fit=crop\"]', 'Luxury Hotel Travel Team', 'Gardens & Parks', 156, 1, '2025-12-22 08:42:54', '2025-12-22 08:42:54', '2025-12-14 08:42:54'),
(7, 'Grand Indonesia Mall: Shopping Paradise', 'grand-indonesia-mall-shopping-paradise', 'Experience world-class shopping at Grand Indonesia Mall, featuring luxury brands, entertainment, and dining options.', '<p>Grand Indonesia Mall is Jakarta\'s premier shopping and entertainment destination, offering a world-class retail experience with luxury brands, modern architecture, and diverse entertainment options. This massive shopping complex spans over 500,000 square meters and attracts millions of visitors annually.</p>\n\n                <h3>Luxury Shopping</h3>\n                <p>The mall features an impressive collection of luxury and international brands including Louis Vuitton, Gucci, Prada, and many others. The shopping experience is enhanced by the mall\'s modern design, excellent customer service, and convenient location in the heart of Jakarta\'s business district.</p>\n\n                <h3>Entertainment & Dining</h3>\n                <p>Beyond shopping, Grand Indonesia offers a complete entertainment experience with a modern cinema, bowling alley, and various dining options. The food court features both local Indonesian cuisine and international restaurants, providing visitors with diverse culinary choices.</p>\n\n                <h3>Visitor Highlights</h3>\n                <ul>\n                    <li>Luxury brand boutiques</li>\n                    <li>Modern cinema complex</li>\n                    <li>Diverse dining options</li>\n                    <li>Entertainment facilities</li>\n                    <li>Central Jakarta location</li>\n                    <li>Easy access from our hotel</li>\n                </ul>\n\n                <p>Grand Indonesia Mall represents the best of modern retail and entertainment in Jakarta. Whether you\'re looking for luxury shopping, entertainment, or simply a place to relax, this mall offers something for everyone. It\'s just a short drive from our hotel, making it convenient for shopping excursions.</p>', 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=800&h=600&fit=crop', '[\"https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=800&h=600&fit=crop\", \"https://images.unsplash.com/photo-1555529669-e69e7aa0ba9a?w=800&h=600&fit=crop\", \"https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=800&h=600&fit=crop\"]', 'Luxury Hotel Travel Team', 'Shopping & Entertainment', 223, 1, '2025-12-22 08:42:54', '2025-12-22 08:42:54', '2025-12-20 08:42:54'),
(8, 'Jakarta Cathedral Museum: Hidden Treasures', 'jakarta-cathedral-museum-hidden-treasures', 'Explore the fascinating museum within Jakarta Cathedral, featuring religious artifacts and historical exhibits.', '<p>The Jakarta Cathedral Museum houses a fascinating collection of religious artifacts, historical documents, and cultural exhibits that tell the story of Christianity in Indonesia. Located within the cathedral complex, this museum offers visitors a deeper understanding of the cathedral\'s history and significance.</p>\n\n                <h3>Museum Collections</h3>\n                <p>The museum features an impressive collection of religious artifacts including ancient bibles, liturgical objects, and historical photographs. Visitors can see the development of the Catholic Church in Indonesia through carefully preserved documents and exhibits.</p>\n\n                <h3>Educational Value</h3>\n                <p>The museum serves as an educational resource for understanding the role of Christianity in Indonesian history and culture. The exhibits are well-organized and provide context for the cathedral\'s architectural and historical significance.</p>\n\n                <h3>What to See</h3>\n                <ul>\n                    <li>Ancient religious artifacts</li>\n                    <li>Historical photographs</li>\n                    <li>Liturgical objects</li>\n                    <li>Church history exhibits</li>\n                    <li>Interactive displays</li>\n                    <li>Educational materials</li>\n                </ul>\n\n                <p>The Jakarta Cathedral Museum provides a fascinating glimpse into the history of Christianity in Indonesia. It\'s a perfect complement to visiting the cathedral itself and offers valuable insights for those interested in religious history and cultural heritage.</p>', 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=800&h=600&fit=crop', '[\"https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=800&h=600&fit=crop\", \"https://images.unsplash.com/photo-1584551246679-0daf3d275d0f?w=800&h=600&fit=crop\", \"https://images.unsplash.com/photo-1591604129939-f1efa4d9f7fa?w=800&h=600&fit=crop\"]', 'Luxury Hotel Travel Team', 'Museums', 134, 1, '2025-12-22 08:42:54', '2025-12-22 08:42:54', '2025-12-13 08:42:54'),
(9, 'Ancol Dreamland: Family Entertainment Complex', 'ancol-dreamland-family-entertainment-complex', 'Enjoy a full day of fun at Ancol Dreamland, featuring beaches, water parks, and entertainment venues for all ages.', '<p>Ancol Dreamland is Jakarta\'s premier entertainment complex, offering a complete recreational experience for families and visitors of all ages. This expansive complex combines beach recreation, water parks, shopping, dining, and entertainment venues all in one location.</p>\n\n                <h3>Diverse Attractions</h3>\n                <p>The complex features Atlantis Water Adventure with thrilling water slides, a private beach area, SeaWorld aquarium, and various entertainment venues. There are also shopping areas, restaurants, and recreational facilities that cater to different interests and age groups.</p>\n\n                <h3>Family-Friendly Activities</h3>\n                <p>Ancol Dreamland is particularly popular with families, offering activities for children and adults alike. From gentle water play areas for young children to exciting roller coasters and shows for teenagers and adults, there\'s something for everyone.</p>\n\n                <h3>Visitor Information</h3>\n                <ul>\n                    <li>Water park with various slides</li>\n                    <li>Private beach area</li>\n                    <li>SeaWorld aquarium</li>\n                    <li>Entertainment venues</li>\n                    <li>Shopping and dining options</li>\n                    <li>Family-friendly environment</li>\n                </ul>\n\n                <p>Ancol Dreamland offers a complete day of entertainment and relaxation. It\'s perfect for families staying at our hotel who want a fun-filled day trip. The complex is about a 30-minute drive from our location, making it easily accessible for day excursions.</p>', 'https://images.unsplash.com/photo-1537953773345-d172ccf13cf1?w=800&h=600&fit=crop', '[\"https://images.unsplash.com/photo-1537953773345-d172ccf13cf1?w=800&h=600&fit=crop\", \"https://images.unsplash.com/photo-1501436513145-30f24e19fcc6?w=800&h=600&fit=crop\", \"https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=800&h=600&fit=crop\"]', 'Luxury Hotel Travel Team', 'Entertainment', 289, 1, '2025-12-22 08:42:54', '2025-12-22 08:42:54', '2025-12-21 08:42:54');

-- --------------------------------------------------------

--
-- Struktur dari tabel `bookings`
--

CREATE TABLE `bookings` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `room_id` bigint UNSIGNED NOT NULL,
  `hotel_id` bigint UNSIGNED NOT NULL,
  `check_in` date NOT NULL,
  `check_out` date NOT NULL,
  `guests` int NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `booking_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','confirmed','cancelled','completed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `special_requests` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `hotels`
--

CREATE TABLE `hotels` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price_per_night` decimal(10,2) NOT NULL,
  `stars` int NOT NULL DEFAULT '3',
  `amenities` json DEFAULT NULL,
  `images` json DEFAULT NULL,
  `featured_image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `hotels`
--

INSERT INTO `hotels` (`id`, `name`, `slug`, `description`, `location`, `price_per_night`, `stars`, `amenities`, `images`, `featured_image`, `is_featured`, `created_at`, `updated_at`) VALUES
(1, 'Grand Hotel Jakarta', 'grand-hotel-jakarta', 'A luxurious 5-star hotel in the heart of Jakarta, offering world-class amenities and exceptional service.', 'Jakarta, Indonesia', 200.00, 5, '\"[\\\"Free WiFi\\\",\\\"Swimming Pool\\\",\\\"Fitness Center\\\",\\\"Spa\\\",\\\"Restaurant\\\",\\\"Room Service\\\",\\\"Concierge\\\"]\"', '\"[\\\"https:\\\\/\\\\/images.unsplash.com\\\\/photo-1566073771259-6a8506099945?w=800&h=600&fit=crop\\\"]\"', 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=800&h=600&fit=crop', 1, '2025-12-22 08:14:20', '2025-12-22 08:14:20');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2025_12_22_123035_create_users_table', 1),
(2, '2025_12_22_123104_create_hotels_table', 1),
(3, '2025_12_22_123143_create_rooms_table', 1),
(4, '2025_12_22_123209_create_bookings_table', 1),
(5, '2025_12_22_123247_create_reviews_table', 1),
(6, '2025_12_22_123327_create_blogs_table', 1),
(7, '2025_12_10_164942_create_reservation_table', 2),
(8, '2025_12_22_150032_rename_check_in_out_columns_in_reservations_table', 3),
(9, '2025_12_22_155721_add_user_id_to_reservations_table', 4),
(10, '2025_12_22_162102_add_role_to_users_table', 5),
(11, '2025_12_22_162700_add_payment_fields_only', 6);

-- --------------------------------------------------------

--
-- Struktur dari tabel `reservations`
--

CREATE TABLE `reservations` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `room_id` bigint NOT NULL,
  `customer_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guest_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `guest_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `guest_phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `number_of_guests` int DEFAULT NULL,
  `special_requests` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_reference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `checked_in_at` timestamp NULL DEFAULT NULL,
  `payment_processed_by` bigint UNSIGNED DEFAULT NULL,
  `reservation_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `customer_phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `check_in` date NOT NULL,
  `check_out` date NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `hotel_id` bigint UNSIGNED NOT NULL,
  `rating` int NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_approved` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `rooms`
--

CREATE TABLE `rooms` (
  `id` bigint UNSIGNED NOT NULL,
  `hotel_id` bigint UNSIGNED NOT NULL,
  `room_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `room_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `capacity` int NOT NULL,
  `price_per_night` decimal(10,2) NOT NULL,
  `available_rooms` int NOT NULL,
  `amenities` json NOT NULL,
  `images` json DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_available` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `rooms`
--

INSERT INTO `rooms` (`id`, `hotel_id`, `room_type`, `room_number`, `capacity`, `price_per_night`, `available_rooms`, `amenities`, `images`, `description`, `is_available`, `created_at`, `updated_at`) VALUES
(1, 1, 'Standard Room', '101', 2, 99.99, 5, '[\"Free WiFi\", \"TV\", \"Air Conditioning\", \"Private Bathroom\", \"Daily Cleaning\"]', '[\"/assets/img/standard.jpg\"]', 'Comfortable standard room with all basic amenities. Perfect for budget travelers.', 1, '2025-12-22 08:14:20', '2025-12-22 08:22:45'),
(2, 1, 'Deluxe Room', '102', 2, 149.99, 3, '[\"Free WiFi\", \"Smart TV\", \"Air Conditioning\", \"Mini-bar\", \"Coffee Maker\", \"City View\", \"Room Service\"]', '[\"/assets/img/deluxe.jpg\"]', 'Spacious deluxe room with queen bed and city view. Includes mini-bar and coffee maker.', 1, '2025-12-22 08:14:20', '2025-12-22 08:27:55'),
(3, 1, 'Family Suite', '201', 4, 249.99, 2, '[\"Free WiFi\", \"2 TVs\", \"Air Conditioning\", \"Kitchenette\", \"Living Area\", \"Balcony\", \"Sofa Bed\"]', '[\"/assets/img/family.jpg\"]', 'Large suite perfect for families. Two bedrooms and a living area.', 1, '2025-12-22 08:14:20', '2025-12-22 08:28:10'),
(4, 1, 'Presidential Suite', '301', 2, 599.99, 1, '[\"Free WiFi\", \"Smart TV\", \"Air Conditioning\", \"Jacuzzi\", \"Butler Service\", \"Private Bar\", \"Panoramic View\", \"King Bed\", \"Bathrobe & Slippers\"]', '[\"https://images.unsplash.com/photo-1590490360182-c33d57733427?w=800&h=600&fit=crop\"]', 'Luxurious presidential suite with panoramic views, jacuzzi, and butler service.', 1, '2025-12-22 08:14:20', '2025-12-22 08:14:20'),
(5, 1, 'Standard Room', '103', 2, 109.99, 4, '[\"Free WiFi\", \"TV\", \"Air Conditioning\", \"Private Bathroom\", \"Garden View\"]', '[\"/assets/img/standard.jpg\"]', 'Another comfortable standard room with garden view.', 1, '2025-12-22 08:14:20', '2025-12-22 08:22:45'),
(6, 1, 'Executive Suite', '202', 2, 299.99, 2, '[\"Free WiFi\", \"Smart TV\", \"Air Conditioning\", \"Work Desk\", \"Premium Toiletries\", \"Express Check-in\"]', '[\"https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=800&h=600&fit=crop\"]', 'Elegant executive suite with work desk and premium amenities.', 1, '2025-12-22 08:14:20', '2025-12-22 08:14:20');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','customer') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'customer',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@admin.com', 'customer', NULL, '$2y$12$TH7saROMrsT7kiExOso.qup6nMCL2y0c9bznSMcRAHkBkZd3ha/Ti', NULL, '2025-12-22 06:21:51', '2025-12-22 06:21:51'),
(2, 'Administrator', 'admin@hotel.test', 'customer', NULL, '$2y$12$KxGwCGjEqvQfqm/rubL01.ibL1otjORHJz/yS/0rfESULDl0a/eh6', NULL, '2025-12-22 06:28:40', '2025-12-22 06:28:40'),
(3, 'Test User', 'test@example.com', 'customer', NULL, '$2y$12$oTGBbm/QWU19CHlGB0JgbO6BdUlATDRsHYdW7tdMrklAKOADTMbJW', NULL, '2025-12-22 06:28:40', '2025-12-22 06:28:40'),
(4, 'customersatu', 'customersatu@mail.com', 'customer', NULL, '$2y$12$wCqin.BKRnXc6sDXWvYTdOVmPmOyEWGgTv02CTuKX7p6wqezUKwxK', NULL, '2025-12-22 08:55:54', '2025-12-22 08:55:54'),
(5, 'customerdua', 'customerdua@mail.com', 'customer', NULL, '$2y$12$TzNJBOMOrsOH1H9TjnJ5GOPiES0Ors8u2yYu26.Lf7J5IVanQRDG.', NULL, '2025-12-22 09:10:12', '2025-12-22 09:10:12'),
(6, 'Admin', 'admin@hotel.com', 'admin', NULL, '$2y$12$Gf0FZdsDh662QO5GF.B4Q.lKy0NbgucodNJLaFzhdHxaEDqHuGHG.', NULL, '2025-12-22 09:30:52', '2025-12-22 09:30:52');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `blogs_slug_unique` (`slug`);

--
-- Indeks untuk tabel `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `bookings_booking_code_unique` (`booking_code`),
  ADD KEY `bookings_user_id_foreign` (`user_id`),
  ADD KEY `bookings_room_id_foreign` (`room_id`),
  ADD KEY `bookings_hotel_id_foreign` (`hotel_id`);

--
-- Indeks untuk tabel `hotels`
--
ALTER TABLE `hotels`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `hotels_slug_unique` (`slug`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reservations_user_id_foreign` (`user_id`),
  ADD KEY `reservations_payment_processed_by_foreign` (`payment_processed_by`);

--
-- Indeks untuk tabel `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reviews_user_id_foreign` (`user_id`),
  ADD KEY `reviews_hotel_id_foreign` (`hotel_id`);

--
-- Indeks untuk tabel `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rooms_hotel_id_foreign` (`hotel_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `hotels`
--
ALTER TABLE `hotels`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_hotel_id_foreign` FOREIGN KEY (`hotel_id`) REFERENCES `hotels` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `reservations_payment_processed_by_foreign` FOREIGN KEY (`payment_processed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `reservations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_hotel_id_foreign` FOREIGN KEY (`hotel_id`) REFERENCES `hotels` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `rooms`
--
ALTER TABLE `rooms`
  ADD CONSTRAINT `rooms_hotel_id_foreign` FOREIGN KEY (`hotel_id`) REFERENCES `hotels` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
