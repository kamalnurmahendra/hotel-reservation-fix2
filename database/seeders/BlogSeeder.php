<?php

namespace Database\Seeders;

use App\Models\Blog;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $blogs = [
            [
                'title' => 'Exploring Jakarta Cathedral: A Historical Gem',
                'slug' => 'exploring-jakarta-cathedral-historical-gem',
                'excerpt' => 'Discover the stunning architecture and rich history of Jakarta Cathedral, one of the most beautiful churches in Southeast Asia.',
                'content' => '<p>Jakarta Cathedral, officially known as the Cathedral of Our Lady of the Assumption, is a magnificent example of neo-Gothic architecture located in the heart of Jakarta. Built in 1901, this stunning cathedral has served as a place of worship and a historical landmark for over a century.</p>

                <h3>A Marvel of Architecture</h3>
                <p>The cathedral\'s towering spires and intricate stone carvings make it one of the most photographed landmarks in Jakarta. The building combines European Gothic elements with local influences, creating a unique architectural style that reflects Jakarta\'s colonial past.</p>

                <h3>Historical Significance</h3>
                <p>Built during the Dutch colonial period, the cathedral has witnessed many important historical events in Indonesia\'s history. It has served as a place of refuge during times of political unrest and continues to be an important religious and cultural center.</p>

                <h3>Visiting Tips</h3>
                <ul>
                    <li>Best time to visit: Weekdays, early morning or late afternoon</li>
                    <li>Dress code: Modest clothing required</li>
                    <li>Photography: Allowed in designated areas</li>
                    <li>Location: Just a 15-minute walk from our hotel</li>
                </ul>

                <p>Located just a short distance from our hotel, Jakarta Cathedral is perfect for a peaceful morning stroll or an afternoon of reflection. Don\'t miss the beautiful stained glass windows and the serene courtyard garden.</p>',
                'featured_image' => 'https://images.unsplash.com/photo-1469474968028-56623f02e42e?w=800&h=600&fit=crop',
                'images' => [
                    'https://images.unsplash.com/photo-1469474968028-56623f02e42e?w=800&h=600&fit=crop',
                    'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800&h=600&fit=crop',
                    'https://images.unsplash.com/photo-1549144511-f099e773c147?w=800&h=600&fit=crop'
                ],
                'author' => 'Luxury Hotel Travel Team',
                'category' => 'Historical Sites',
                'views' => 245,
                'is_published' => true,
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Monas: Symbol of Indonesian Independence',
                'slug' => 'monas-symbol-indonesian-independence',
                'excerpt' => 'Climb to the top of Jakarta\'s iconic Monas monument for breathtaking views and learn about Indonesia\'s struggle for independence.',
                'content' => '<p>The National Monument (Monas) is Jakarta\'s most recognizable landmark and a powerful symbol of Indonesian independence. Standing at 132 meters tall, this obelisk-shaped monument offers panoramic views of the city and houses a museum dedicated to Indonesia\'s independence struggle.</p>

                <h3>The Monument\'s Design</h3>
                <p>Designed by Indonesian architects, Monas represents the philosophy of Lingga and Yoni, symbolizing the balance between male and female energies. The monument is topped with a flame coated in 35 kg of gold, representing the eternal flame of independence.</p>

                <h3>Museum and Exhibits</h3>
                <p>Inside the base of the monument, visitors can explore dioramas depicting Indonesia\'s independence struggle, from the early nationalist movements to the proclamation of independence in 1945. The exhibits provide valuable insights into the country\'s history.</p>

                <h3>Visiting Information</h3>
                <ul>
                    <li>Height: 132 meters (433 feet)</li>
                    <li>Elevator access to observation deck</li>
                    <li>Museum entrance fee: Very affordable</li>
                    <li>Best views: Early morning or sunset</li>
                    <li>Distance from hotel: 20-minute drive</li>
                </ul>

                <p>Monas is not just a monument; it\'s a journey through Indonesia\'s history. The observation deck offers stunning 360-degree views of Jakarta, making it a must-visit destination during your stay.</p>',
                'featured_image' => 'https://images.unsplash.com/photo-1582515073490-39981397c445?w=800&h=600&fit=crop',
                'images' => [
                    'https://images.unsplash.com/photo-1582515073490-39981397c445?w=800&h=600&fit=crop',
                    'https://images.unsplash.com/photo-1552832230-c0197dd311b5?w=800&h=600&fit=crop',
                    'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=800&h=600&fit=crop'
                ],
                'author' => 'Luxury Hotel Travel Team',
                'category' => 'Landmarks',
                'views' => 312,
                'is_published' => true,
                'published_at' => now()->subDays(3),
            ],
            [
                'title' => 'Jakarta Cathedral: Gothic Beauty in the Tropics',
                'slug' => 'jakarta-cathedral-gothic-beauty-tropics',
                'excerpt' => 'Marvel at the stunning neo-Gothic architecture of Jakarta Cathedral, a peaceful oasis in the bustling city center.',
                'content' => '<p>Jakarta Cathedral stands as a testament to the city\'s colonial heritage and architectural diversity. This magnificent neo-Gothic church, built in 1901, features intricate stone carvings, towering spires, and beautiful stained glass windows that create a serene atmosphere amidst the urban bustle.</p>

                <h3>Architectural Marvel</h3>
                <p>The cathedral\'s design combines European Gothic elements with tropical adaptations, including ventilation systems suitable for Jakarta\'s climate. The twin spires reach 60 meters into the sky, making it one of the tallest churches in Southeast Asia.</p>

                <h3>Interior Beauty</h3>
                <p>Inside, visitors are greeted by stunning stained glass windows depicting biblical scenes, ornate wooden carvings, and a peaceful nave that can accommodate over 1,000 worshippers. The cathedral\'s pipe organ, imported from Germany, provides beautiful music during services.</p>

                <h3>What to See</h3>
                <ul>
                    <li>Beautiful stained glass windows</li>
                    <li>Ornate altar and religious artifacts</li>
                    <li>Serene courtyard garden</li>
                    <li>Colonial-era architecture</li>
                    <li>Regular organ concerts</li>
                </ul>

                <p>Just a 15-minute walk from our hotel, Jakarta Cathedral offers a perfect opportunity for quiet reflection and architectural appreciation. Whether you\'re religious or simply love beautiful buildings, this cathedral is a must-visit.</p>',
                'featured_image' => 'https://images.unsplash.com/photo-1469474968028-56623f02e42e?w=800&h=600&fit=crop',
                'images' => [
                    'https://images.unsplash.com/photo-1469474968028-56623f02e42e?w=800&h=600&fit=crop',
                    'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800&h=600&fit=crop',
                    'https://images.unsplash.com/photo-1549144511-f099e773c147?w=800&h=600&fit=crop'
                ],
                'author' => 'Luxury Hotel Travel Team',
                'category' => 'Religious Sites',
                'views' => 189,
                'is_published' => true,
                'published_at' => now()->subDays(7),
            ],
            [
                'title' => 'Istiqlal Mosque: Modern Islamic Architecture',
                'slug' => 'istiqlal-mosque-modern-islamic-architecture',
                'excerpt' => 'Visit Indonesia\'s largest mosque and witness the harmonious blend of Islamic and modern architectural elements.',
                'content' => '<p>The Istiqlal Mosque is a masterpiece of modern Islamic architecture and Indonesia\'s largest mosque, capable of accommodating over 120,000 worshippers. Located next to Jakarta Cathedral, it symbolizes the country\'s commitment to religious harmony and architectural innovation.</p>

                <h3>Architectural Innovation</h3>
                <p>Designed by Indonesian architect Frederich Silaban, the mosque features a unique dome supported by 12 pillars, representing the 12 Islamic months. The building combines traditional Islamic elements with modern construction techniques, creating a space that is both spiritually uplifting and functionally excellent.</p>

                <h3>Interior Features</h3>
                <p>The prayer hall is adorned with beautiful calligraphy, intricate geometric patterns, and modern lighting that enhances the spiritual atmosphere. The mosque also houses a library, conference rooms, and facilities for Islamic education.</p>

                <h3>Visiting Guidelines</h3>
                <ul>
                    <li>Modest dress required for all visitors</li>
                    <li>Shoes must be removed in prayer areas</li>
                    <li>Photography allowed in designated areas</li>
                    <li>Free entry for all visitors</li>
                    <li>Open to non-Muslims during non-prayer times</li>
                </ul>

                <p>The Istiqlal Mosque stands as a symbol of Indonesia\'s Islamic heritage and architectural prowess. Its proximity to Jakarta Cathedral also represents the country\'s tradition of religious tolerance and harmony.</p>',
                'featured_image' => 'https://images.unsplash.com/photo-1584551246679-0daf3d275d0f?w=800&h=600&fit=crop',
                'images' => [
                    'https://images.unsplash.com/photo-1584551246679-0daf3d275d0f?w=800&h=600&fit=crop',
                    'https://images.unsplash.com/photo-1591604129939-f1efa4d9f7fa?w=800&h=600&fit=crop',
                    'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=800&h=600&fit=crop'
                ],
                'author' => 'Luxury Hotel Travel Team',
                'category' => 'Religious Sites',
                'views' => 267,
                'is_published' => true,
                'published_at' => now()->subDays(4),
            ],
            [
                'title' => 'Taman Mini Indonesia Indah: Cultural Journey',
                'slug' => 'taman-mini-indonesia-indah-cultural-journey',
                'excerpt' => 'Explore Indonesia\'s diverse cultures at Taman Mini, where each province has its own traditional house and cultural exhibits.',
                'content' => '<p>Taman Mini Indonesia Indah (Beautiful Indonesia Miniature Park) is a unique cultural park that showcases the diversity of Indonesia\'s 34 provinces through traditional architecture, cultural performances, and educational exhibits. This 100-hectare park offers visitors a comprehensive journey through Indonesia\'s rich cultural heritage.</p>

                <h3>Provincial Pavilions</h3>
                <p>Each province has its own pavilion featuring traditional houses, museums, and cultural exhibits. From the distinctive Minangkabau houses of West Sumatra to the towering Dayak longhouses of Kalimantan, visitors can experience the architectural diversity of the archipelago.</p>

                <h3>Cultural Performances</h3>
                <p>The park regularly hosts traditional dance performances, music shows, and cultural demonstrations from different regions. The open-air theater can accommodate thousands of visitors for major performances and festivals.</p>

                <h3>What to Experience</h3>
                <ul>
                    <li>Traditional houses from each province</li>
                    <li>Cultural museums and exhibits</li>
                    <li>Regular dance and music performances</li>
                    <li>Beautiful gardens and recreational areas</li>
                    <li>Educational tours for students</li>
                    <li>Photography opportunities</li>
                </ul>

                <p>Taman Mini offers a comprehensive introduction to Indonesia\'s cultural diversity in one location. It\'s perfect for visitors who want to understand the country\'s rich heritage and regional differences. The park is about a 45-minute drive from our hotel, making it an excellent day trip destination.</p>',
                'featured_image' => 'https://images.unsplash.com/photo-1582515073490-39981397c445?w=800&h=600&fit=crop',
                'images' => [
                    'https://images.unsplash.com/photo-1582515073490-39981397c445?w=800&h=600&fit=crop',
                    'https://images.unsplash.com/photo-1552832230-c0197dd311b5?w=800&h=600&fit=crop',
                    'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=800&h=600&fit=crop'
                ],
                'author' => 'Luxury Hotel Travel Team',
                'category' => 'Cultural Sites',
                'views' => 198,
                'is_published' => true,
                'published_at' => now()->subDays(6),
            ],
            [
                'title' => 'Jakarta Cathedral Gardens: Urban Oasis',
                'slug' => 'jakarta-cathedral-gardens-urban-oasis',
                'excerpt' => 'Find peace and tranquility in the beautiful gardens surrounding Jakarta Cathedral, perfect for a relaxing stroll.',
                'content' => '<p>The gardens surrounding Jakarta Cathedral offer a peaceful retreat from the bustling streets of Jakarta. These beautifully maintained gardens provide a serene environment for reflection, photography, and quiet contemplation amidst the city\'s urban landscape.</p>

                <h3>Garden Features</h3>
                <p>The cathedral gardens feature well-manicured lawns, shaded walkways, and beautiful flower beds. Ancient trees provide natural shade, creating cool spots perfect for resting during hot Jakarta days. The gardens also include decorative fountains and statues that add to the peaceful atmosphere.</p>

                <h3>Perfect for Photography</h3>
                <p>Photography enthusiasts will love the gardens\' picturesque settings. The combination of Gothic architecture and tropical greenery creates stunning visual compositions. The gardens are particularly beautiful during sunrise and sunset when the lighting creates dramatic effects.</p>

                <h3>Visitor Experience</h3>
                <ul>
                    <li>Free entry to gardens</li>
                    <li>Peaceful walking paths</li>
                    <li>Photography-friendly locations</li>
                    <li>Shaded seating areas</li>
                    <li>Beautiful floral displays</li>
                    <li>Quiet reflection spots</li>
                </ul>

                <p>The Jakarta Cathedral gardens offer a perfect blend of natural beauty and architectural splendor. Whether you\'re looking for a quiet moment of reflection or simply want to enjoy some beautiful scenery, these gardens provide an ideal escape from the city\'s hustle and bustle.</p>',
                'featured_image' => 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=800&h=600&fit=crop',
                'images' => [
                    'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=800&h=600&fit=crop',
                    'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800&h=600&fit=crop',
                    'https://images.unsplash.com/photo-1549144511-f099e773c147?w=800&h=600&fit=crop'
                ],
                'author' => 'Luxury Hotel Travel Team',
                'category' => 'Gardens & Parks',
                'views' => 156,
                'is_published' => true,
                'published_at' => now()->subDays(8),
            ],
            [
                'title' => 'Grand Indonesia Mall: Shopping Paradise',
                'slug' => 'grand-indonesia-mall-shopping-paradise',
                'excerpt' => 'Experience world-class shopping at Grand Indonesia Mall, featuring luxury brands, entertainment, and dining options.',
                'content' => '<p>Grand Indonesia Mall is Jakarta\'s premier shopping and entertainment destination, offering a world-class retail experience with luxury brands, modern architecture, and diverse entertainment options. This massive shopping complex spans over 500,000 square meters and attracts millions of visitors annually.</p>

                <h3>Luxury Shopping</h3>
                <p>The mall features an impressive collection of luxury and international brands including Louis Vuitton, Gucci, Prada, and many others. The shopping experience is enhanced by the mall\'s modern design, excellent customer service, and convenient location in the heart of Jakarta\'s business district.</p>

                <h3>Entertainment & Dining</h3>
                <p>Beyond shopping, Grand Indonesia offers a complete entertainment experience with a modern cinema, bowling alley, and various dining options. The food court features both local Indonesian cuisine and international restaurants, providing visitors with diverse culinary choices.</p>

                <h3>Visitor Highlights</h3>
                <ul>
                    <li>Luxury brand boutiques</li>
                    <li>Modern cinema complex</li>
                    <li>Diverse dining options</li>
                    <li>Entertainment facilities</li>
                    <li>Central Jakarta location</li>
                    <li>Easy access from our hotel</li>
                </ul>

                <p>Grand Indonesia Mall represents the best of modern retail and entertainment in Jakarta. Whether you\'re looking for luxury shopping, entertainment, or simply a place to relax, this mall offers something for everyone. It\'s just a short drive from our hotel, making it convenient for shopping excursions.</p>',
                'featured_image' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=800&h=600&fit=crop',
                'images' => [
                    'https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=800&h=600&fit=crop',
                    'https://images.unsplash.com/photo-1555529669-e69e7aa0ba9a?w=800&h=600&fit=crop',
                    'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=800&h=600&fit=crop'
                ],
                'author' => 'Luxury Hotel Travel Team',
                'category' => 'Shopping & Entertainment',
                'views' => 223,
                'is_published' => true,
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'Jakarta Cathedral Museum: Hidden Treasures',
                'slug' => 'jakarta-cathedral-museum-hidden-treasures',
                'excerpt' => 'Explore the fascinating museum within Jakarta Cathedral, featuring religious artifacts and historical exhibits.',
                'content' => '<p>The Jakarta Cathedral Museum houses a fascinating collection of religious artifacts, historical documents, and cultural exhibits that tell the story of Christianity in Indonesia. Located within the cathedral complex, this museum offers visitors a deeper understanding of the cathedral\'s history and significance.</p>

                <h3>Museum Collections</h3>
                <p>The museum features an impressive collection of religious artifacts including ancient bibles, liturgical objects, and historical photographs. Visitors can see the development of the Catholic Church in Indonesia through carefully preserved documents and exhibits.</p>

                <h3>Educational Value</h3>
                <p>The museum serves as an educational resource for understanding the role of Christianity in Indonesian history and culture. The exhibits are well-organized and provide context for the cathedral\'s architectural and historical significance.</p>

                <h3>What to See</h3>
                <ul>
                    <li>Ancient religious artifacts</li>
                    <li>Historical photographs</li>
                    <li>Liturgical objects</li>
                    <li>Church history exhibits</li>
                    <li>Interactive displays</li>
                    <li>Educational materials</li>
                </ul>

                <p>The Jakarta Cathedral Museum provides a fascinating glimpse into the history of Christianity in Indonesia. It\'s a perfect complement to visiting the cathedral itself and offers valuable insights for those interested in religious history and cultural heritage.</p>',
                'featured_image' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=800&h=600&fit=crop',
                'images' => [
                    'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=800&h=600&fit=crop',
                    'https://images.unsplash.com/photo-1584551246679-0daf3d275d0f?w=800&h=600&fit=crop',
                    'https://images.unsplash.com/photo-1591604129939-f1efa4d9f7fa?w=800&h=600&fit=crop'
                ],
                'author' => 'Luxury Hotel Travel Team',
                'category' => 'Museums',
                'views' => 134,
                'is_published' => true,
                'published_at' => now()->subDays(9),
            ],
            [
                'title' => 'Ancol Dreamland: Family Entertainment Complex',
                'slug' => 'ancol-dreamland-family-entertainment-complex',
                'excerpt' => 'Enjoy a full day of fun at Ancol Dreamland, featuring beaches, water parks, and entertainment venues for all ages.',
                'content' => '<p>Ancol Dreamland is Jakarta\'s premier entertainment complex, offering a complete recreational experience for families and visitors of all ages. This expansive complex combines beach recreation, water parks, shopping, dining, and entertainment venues all in one location.</p>

                <h3>Diverse Attractions</h3>
                <p>The complex features Atlantis Water Adventure with thrilling water slides, a private beach area, SeaWorld aquarium, and various entertainment venues. There are also shopping areas, restaurants, and recreational facilities that cater to different interests and age groups.</p>

                <h3>Family-Friendly Activities</h3>
                <p>Ancol Dreamland is particularly popular with families, offering activities for children and adults alike. From gentle water play areas for young children to exciting roller coasters and shows for teenagers and adults, there\'s something for everyone.</p>

                <h3>Visitor Information</h3>
                <ul>
                    <li>Water park with various slides</li>
                    <li>Private beach area</li>
                    <li>SeaWorld aquarium</li>
                    <li>Entertainment venues</li>
                    <li>Shopping and dining options</li>
                    <li>Family-friendly environment</li>
                </ul>

                <p>Ancol Dreamland offers a complete day of entertainment and relaxation. It\'s perfect for families staying at our hotel who want a fun-filled day trip. The complex is about a 30-minute drive from our location, making it easily accessible for day excursions.</p>',
                'featured_image' => 'https://images.unsplash.com/photo-1537953773345-d172ccf13cf1?w=800&h=600&fit=crop',
                'images' => [
                    'https://images.unsplash.com/photo-1537953773345-d172ccf13cf1?w=800&h=600&fit=crop',
                    'https://images.unsplash.com/photo-1501436513145-30f24e19fcc6?w=800&h=600&fit=crop',
                    'https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=800&h=600&fit=crop'
                ],
                'author' => 'Luxury Hotel Travel Team',
                'category' => 'Entertainment',
                'views' => 289,
                'is_published' => true,
                'published_at' => now()->subDays(1),
            ],
        ];

        foreach ($blogs as $blogData) {
            Blog::create($blogData);
        }
    }
}
