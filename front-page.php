<?php get_template_part('templates/header'); ?>

<!-- Hero Section -->
<section class="relative flex items-center justify-center overflow-hidden md:min-h-screen h-[32rem]">
    <?php
    // Get hero background image from Customizer
    $hero_bg = get_theme_mod('hero_background_image');

    // Fallback to default image if not set
    if (empty($hero_bg)) {
        $hero_bg = home_url() . '/wp-content/uploads/2025/08/padar-island-hero.webp';
    }
    ?>
    <img src="<?php echo esc_url($hero_bg); ?>"
        alt="Bali Luxury Transport - Premium Travel Experience"
        title="Your Premium Travel Experience in Bali"
        class="absolute inset-0 object-cover w-full h-full">
    <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/60 to-black/40"></div>

    <div class="container relative z-10 px-4 mx-auto md:px-8">
        <div class="max-w-5xl mx-auto p-6 sm:p-8 md:p-12">
            <h1 class="mb-4 text-2xl font-bold leading-tight text-white sm:text-3xl md:text-5xl lg:text-7xl sm:mb-6">
                Bali Luxury Transport
                <span class="block mt-2 text-lbyellow drop-shadow-[0_2px_10px_rgba(251,185,36,0.5)]">Your Premium Travel Experience in Bali</span>
                <span class="block text-lg sm:text-xl md:text-2xl lg:text-4xl font-light mt-2">Exclusive, Comfortable, and Safe Transportation</span>
            </h1>

            <p class="max-w-3xl mb-6 text-sm leading-relaxed text-gray-200 sm:text-base md:text-lg lg:text-xl sm:mb-8">
                Discover the best of Bali with Bali Luxury Transport, offering premium, personalized transport services including private chauffeur, luxury car rental, and VIP airport transfers.
            </p>

            <a href="https://wa.me/13433085309?text=Hello%20Bali%20Luxury%20Transport%2C%20I%27m%20interested%20in%20booking%20a%20service"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-block px-6 py-3 text-base font-bold text-black transition-all duration-300 transform shadow-2xl bg-lbyellow hover:bg-yellow-500 hover:scale-105 hover:shadow-[0_8px_32px_0_rgba(251,185,36,0.4)] sm:px-8 sm:py-4 sm:text-lg">
                Start Your Journey <i class="ml-2 text-black ti ti-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- Welcome/Intro Section -->
<section id="about" class="relative py-12 bg-gradient-to-b from-black via-gray-900 to-black md:py-20">
    <div class="container px-4 mx-auto md:px-8">
        <div class="max-w-4xl mx-auto text-center p-10 md:p-1">
            <h2 class="mb-6 text-3xl font-bold text-white md:text-5xl">
                Why Choose <span class="text-lbyellow drop-shadow-[0_2px_10px_rgba(251,185,36,0.3)]">Bali Luxury Transport</span>?
            </h2>
            <p class="text-base leading-relaxed text-gray-300 md:text-lg">
                At Bali Luxury Transport, we specialize in providing exceptional transportation for discerning travelers. With over 10 years of experience in luxury travel, our team ensures a smooth, comfortable, and stylish journey across Bali. From private tours to airport transfers, we cater to your every need with professionalism and attention to detail. We are proud to have earned the trust of high-net-worth individuals, corporate executives, honeymooners, and VIP guests from around the world.
            </p>

        </div>
    </div>
</section>
<!-- Why Choose Us -->
<section class="relative py-12 bg-gradient-to-b from-black via-gray-900 to-black md:py-20">
    <div class="container px-4 mx-auto md:px-8">
        <div class="mb-12 text-center md:mb-16">
            <h2 class="mb-6 text-3xl font-bold text-white md:text-5xl">
                Your Luxury Journey <span class="text-lbyellow drop-shadow-[0_2px_10px_rgba(251,185,36,0.3)]">Starts Here</span>
            </h2>
        </div>

        <div class="relative">
            <div class="swiper whyChooseSwiper">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="flex flex-col h-full p-8 text-center transition-all duration-300 rounded-2xl backdrop-blur-xl bg-white/5 border border-white/10 hover:bg-white/10 hover:border-lbyellow/40 hover:shadow-[0_8px_32px_0_rgba(251,185,36,0.2)]">
                            <div class="flex items-center justify-center w-20 h-20 mx-auto mb-6 rounded-xl backdrop-blur-md bg-lbyellow/20 border border-lbyellow/30">
                                <i class="text-5xl ti ti-steering-wheel text-lbyellow drop-shadow-[0_2px_10px_rgba(251,185,36,0.5)]"></i>
                            </div>
                            <h3 class="mb-4 text-xl font-bold text-white">Expert Drivers</h3>
                            <p class="text-gray-300">
                                All our drivers are highly trained and experienced, with a focus on safety and customer service
                            </p>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="flex flex-col h-full p-8 text-center transition-all duration-300 rounded-2xl backdrop-blur-xl bg-white/5 border border-white/10 hover:bg-white/10 hover:border-lbyellow/40 hover:shadow-[0_8px_32px_0_rgba(251,185,36,0.2)]">
                            <div class="flex items-center justify-center w-20 h-20 mx-auto mb-6 rounded-xl backdrop-blur-md bg-lbyellow/20 border border-lbyellow/30">
                                <i class="text-5xl ti ti-car text-lbyellow drop-shadow-[0_2px_10px_rgba(251,185,36,0.5)]"></i>
                            </div>
                            <h3 class="mb-4 text-xl font-bold text-white">Luxury Vehicles</h3>
                            <p class="text-gray-300">
                                Our fleet includes the latest models of luxury cars, fully equipped with modern amenities for a premium experience
                            </p>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="flex flex-col h-full p-8 text-center transition-all duration-300 rounded-2xl backdrop-blur-xl bg-white/5 border border-white/10 hover:bg-white/10 hover:border-lbyellow/40 hover:shadow-[0_8px_32px_0_rgba(251,185,36,0.2)]">
                            <div class="flex items-center justify-center w-20 h-20 mx-auto mb-6 rounded-xl backdrop-blur-md bg-lbyellow/20 border border-lbyellow/30">
                                <i class="text-5xl ti ti-clock text-lbyellow drop-shadow-[0_2px_10px_rgba(251,185,36,0.5)]"></i>
                            </div>
                            <h3 class="mb-4 text-xl font-bold text-white">Reliable & On-Time</h3>
                            <p class="text-gray-300">
                                We value your time. Expect punctual service every time, ensuring you reach your destination without stress
                            </p>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="flex flex-col h-full p-8 text-center transition-all duration-300 rounded-2xl backdrop-blur-xl bg-white/5 border border-white/10 hover:bg-white/10 hover:border-lbyellow/40 hover:shadow-[0_8px_32px_0_rgba(251,185,36,0.2)]">
                            <div class="flex items-center justify-center w-20 h-20 mx-auto mb-6 rounded-xl backdrop-blur-md bg-lbyellow/20 border border-lbyellow/30">
                                <i class="text-4xl ti ti-adjustments text-lbyellow drop-shadow-[0_2px_10px_rgba(251,185,36,0.5)]"></i>
                            </div>
                            <h3 class="mb-4 text-xl font-bold text-white">Tailored Experiences</h3>
                            <p class="text-gray-300">
                                We offer personalized transportation services, from airport transfers to full-day tours, to match your exact preferences
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Luxury Tours Section -->
<section id="service" class="relative py-12 bg-gradient-to-b from-black via-gray-900 to-black md:py-20">
    <div class="container px-4 mx-auto md:px-8">
        <div class="mb-12 text-center md:mb-16">
            <h2 class="mb-6 text-3xl font-bold text-white md:text-5xl">
                Our <span class="text-lbyellow drop-shadow-[0_2px_10px_rgba(251,185,36,0.3)]">Luxury Transport Services</span>
            </h2>
            <p class="max-w-3xl mx-auto text-base leading-relaxed text-gray-300 md:text-lg">
                Premium Fleet for Every Need - Experience Bali in style with our exclusive transport services
            </p>
        </div>

        <div class="relative">
            <div class="swiper luxurytourSwiper">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <!-- Day Trip -->
                        <div class="overflow-hidden transition-all duration-300 rounded-2xl backdrop-blur-xl bg-white/5 border border-white/10 group hover:bg-white/10 hover:border-lbyellow/40 hover:-translate-y-2 hover:shadow-[0_8px_32px_0_rgba(251,185,36,0.2)]">
                            <div class="relative h-64 overflow-hidden">
                                <?php
                                $day_trip_img = get_theme_mod('tour_day_trip_image');
                                if (empty($day_trip_img)) {
                                    $day_trip_img = home_url() . '/wp-content/uploads/2025/08/padar-day-trip.webp';
                                }
                                ?>
                                <img src="<?php echo esc_url($day_trip_img); ?>"
                                    alt="Luxury Car Rental Bali"
                                    title="Luxury Car Rental Bali"
                                    class="object-cover w-full h-full transition-transform duration-500 group-hover:scale-110">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>
                            </div>
                            <div class="p-6">
                                <h3 class="mb-3 text-2xl font-bold text-white transition-colors duration-300 group-hover:text-lbyellow">Luxury Car Rental Bali</h3>
                                <p class="mb-4 leading-relaxed text-gray-300">
                                    Explore Bali at your own pace with a luxury car rental. Whether you prefer a sleek sedan or a spacious SUV, our cars are perfect for those who demand the best.
                                </p>
                                <?php
                                $day_trip_msg = "Hello Bali Luxury Transport, I'm interested in booking Luxury Car Rental. Can you provide more details about availability and pricing?";
                                ?>
                                <a href="https://wa.me/13433085309?text=<?php echo urlencode($day_trip_msg); ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-block px-6 py-3 text-sm font-bold text-black transition-all duration-300 bg-lbyellow hover:bg-yellow-500 hover:shadow-[0_4px_16px_0_rgba(251,185,36,0.4)]">
                                    Book Now <i class="ml-2 text-black ti ti-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <!-- Liveaboard -->
                        <div class="overflow-hidden transition-all duration-300 rounded-2xl backdrop-blur-xl bg-white/5 border border-white/10 group hover:bg-white/10 hover:border-lbyellow/40 hover:-translate-y-2 hover:shadow-[0_8px_32px_0_rgba(251,185,36,0.2)]">
                            <div class="relative h-64 overflow-hidden">
                                <?php
                                $liveaboard_img = get_theme_mod('tour_liveaboard_image');
                                if (empty($liveaboard_img)) {
                                    $liveaboard_img = home_url() . '/wp-content/uploads/2025/08/liveaboard-phinisi.webp';
                                }
                                ?>
                                <img src="<?php echo esc_url($liveaboard_img); ?>"
                                    alt="Private Chauffeur Service"
                                    title="Private Chauffeur Service"
                                    class="object-cover w-full h-full transition-transform duration-500 group-hover:scale-110">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>
                            </div>
                            <div class="p-6">
                                <h3 class="mb-3 text-2xl font-bold text-white transition-colors duration-300 group-hover:text-lbyellow">Private Chauffeur Service</h3>
                                <p class="mb-4 leading-relaxed text-gray-300">
                                    Experience convenience and sophistication with a private chauffeur. Our professional drivers speak English and are dedicated to making your trip effortless.
                                </p>
                                <?php
                                $liveaboard_msg = "Hello Bali Luxury Transport, I'm interested in booking Private Chauffeur Service. Can you provide more details about availability and pricing?";
                                ?>
                                <a href="https://wa.me/13433085309?text=<?php echo urlencode($liveaboard_msg); ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-block px-6 py-3 text-sm font-bold text-black transition-all duration-300 bg-lbyellow hover:bg-yellow-500">
                                    Book Now <i class="ml-2 text-black ti ti-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <!-- Honeymoon Tours -->
                        <div class="overflow-hidden transition-all duration-300 rounded-2xl backdrop-blur-xl bg-white/5 border border-white/10 group hover:bg-white/10 hover:border-lbyellow/40 hover:-translate-y-2 hover:shadow-[0_8px_32px_0_rgba(251,185,36,0.2)]">
                            <div class="relative h-64 overflow-hidden">
                                <?php
                                $honeymoon_img = get_theme_mod('tour_honeymoon_image');
                                if (empty($honeymoon_img)) {
                                    $honeymoon_img = home_url() . '/wp-content/uploads/2025/08/honeymoon-padar.webp';
                                }
                                ?>
                                <img src="<?php echo esc_url($honeymoon_img); ?>"
                                    alt="VIP Airport Transfers"
                                    title="VIP Airport Transfers"
                                    class="object-cover w-full h-full transition-transform duration-500 group-hover:scale-110">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>
                            </div>
                            <div class="p-6">
                                <h3 class="mb-3 text-2xl font-bold text-white transition-colors duration-300 group-hover:text-lbyellow">VIP Airport Transfers</h3>
                                <p class="mb-4 leading-relaxed text-gray-300">
                                    Arrive in Bali in style with our VIP airport transfer service. From Ngurah Rai International Airport to your hotel or villa, enjoy a smooth and seamless transfer.
                                </p>
                                <?php
                                $honeymoon_msg = "Hello Bali Luxury Transport, I'm interested in booking VIP Airport Transfer. Can you provide more details about availability and pricing?";
                                ?>
                                <a href="https://wa.me/13433085309?text=<?php echo urlencode($honeymoon_msg); ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-block px-6 py-3 text-sm font-bold text-black transition-all duration-300 bg-lbyellow hover:bg-yellow-500">
                                    Book Now <i class="ml-2 text-black ti ti-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <!-- Private Charter -->
                        <div class="overflow-hidden transition-all duration-300 rounded-2xl backdrop-blur-xl bg-white/5 border border-white/10 group hover:bg-white/10 hover:border-lbyellow/40 hover:-translate-y-2 hover:shadow-[0_8px_32px_0_rgba(251,185,36,0.2)]">
                            <div class="relative h-64 overflow-hidden">
                                <?php
                                $private_charter_img = get_theme_mod('tour_private_charter_image');
                                if (empty($private_charter_img)) {
                                    $private_charter_img = home_url() . '/wp-content/uploads/2025/08/private-charter.webp';
                                }
                                ?>
                                <img src="<?php echo esc_url($private_charter_img); ?>"
                                    alt="Luxury Limousine Hire"
                                    title="Luxury Limousine Hire"
                                    class="object-cover w-full h-full transition-transform duration-500 group-hover:scale-110">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>
                            </div>
                            <div class="p-6">
                                <h3 class="mb-3 text-2xl font-bold text-white transition-colors duration-300 group-hover:text-lbyellow">Luxury Limousine Hire</h3>
                                <p class="mb-4 leading-relaxed text-gray-300">
                                    For those special occasions, our limousine service offers unparalleled luxury. Perfect for weddings, corporate events, or simply a glamorous night out.
                                </p>
                                <?php
                                $charter_msg = "Hello Bali Luxury Transport, I'm interested in booking Luxury Limousine Hire. Can you provide more details about availability and pricing?";
                                ?>
                                <a href="https://wa.me/13433085309?text=<?php echo urlencode($charter_msg); ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-block px-6 py-3 text-sm font-bold text-black transition-all duration-300 bg-lbyellow hover:bg-yellow-500">
                                    Book Now <i class="ml-2 text-black ti ti-arrow-right"></i>
                                </a>
                            </div>
                        </div>

                    </div>
                    <div class="swiper-slide">
                        <!-- Family Experiences -->
                        <div class="overflow-hidden transition-all duration-300 rounded-2xl backdrop-blur-xl bg-white/5 border border-white/10 group hover:bg-white/10 hover:border-lbyellow/40 hover:-translate-y-2 hover:shadow-[0_8px_32px_0_rgba(251,185,36,0.2)]">
                            <div class="relative h-64 overflow-hidden">
                                <?php
                                $family_tour_img = get_theme_mod('tour_family_tour_image');
                                if (empty($family_tour_img)) {
                                    $family_tour_img = home_url() . '/wp-content/uploads/2025/08/family-tour.webp';
                                }
                                ?>
                                <img src="<?php echo esc_url($family_tour_img); ?>"
                                    alt="Event Transport Solutions"
                                    title="Event Transport Solutions"
                                    class="object-cover w-full h-full transition-transform duration-500 group-hover:scale-110">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>
                            </div>
                            <div class="p-6">
                                <h3 class="mb-3 text-2xl font-bold text-white transition-colors duration-300 group-hover:text-lbyellow">Event Transport Solutions</h3>
                                <p class="mb-4 leading-relaxed text-gray-300">
                                    Planning a special event in Bali? Whether it's a wedding, corporate function, or private party, we offer customized transportation solutions for your guests.
                                </p>
                                <?php
                                $family_msg = "Hello Bali Luxury Transport, I'm interested in booking Event Transport Solutions. Can you provide more details about availability and pricing?";
                                ?>
                                <a href="https://wa.me/13433085309?text=<?php echo urlencode($family_msg); ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-block px-6 py-3 text-sm font-bold text-black transition-all duration-300 bg-lbyellow hover:bg-yellow-500">
                                    Book Now <i class="ml-2 text-black ti ti-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <!-- Photography Tours -->
                        <div class="overflow-hidden transition-all duration-300 rounded-2xl backdrop-blur-xl bg-white/5 border border-white/10 group hover:bg-white/10 hover:border-lbyellow/40 hover:-translate-y-2 hover:shadow-[0_8px_32px_0_rgba(251,185,36,0.2)]">
                            <div class="relative h-64 overflow-hidden">
                                <?php
                                $photography_tour_img = get_theme_mod('tour_photography_tour_image');
                                if (empty($photography_tour_img)) {
                                    $photography_tour_img = home_url() . '/wp-content/uploads/2025/08/photography-tour.webp';
                                }
                                ?>
                                <img src="<?php echo esc_url($photography_tour_img); ?>"
                                    alt="Full Day Tours"
                                    title="Full Day Tours"
                                    class="object-cover w-full h-full transition-transform duration-500 group-hover:scale-110">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>
                            </div>
                            <div class="p-6">
                                <h3 class="mb-3 text-2xl font-bold text-white transition-colors duration-300 group-hover:text-lbyellow">Full Day Tours</h3>
                                <p class="mb-4 leading-relaxed text-gray-300">
                                    Experience Bali's beauty with our full-day tour packages. Visit temples, beaches, rice terraces, and more with our professional drivers and comfortable vehicles.
                                </p>
                                <?php
                                $photo_msg = "Hello Bali Luxury Transport, I'm interested in booking Full Day Tours. Can you provide more details about availability and pricing?";
                                ?>
                                <a href="https://wa.me/13433085309?text=<?php echo urlencode($photo_msg); ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-block px-6 py-3 text-sm font-bold text-black transition-all duration-300 bg-lbyellow hover:bg-yellow-500">
                                    Book Now <i class="ml-2 text-black ti ti-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>

    </div>
</section>

<!-- Destinations Gallery -->
<section class="relative py-12 bg-gradient-to-b from-black via-gray-900 to-black md:py-20">
    <div class="container px-4 mx-auto md:px-8">
        <div class="mb-12 text-center md:mb-16">
            <h2 class="mb-6 text-3xl font-bold text-white md:text-5xl">
                Explore <span class="text-lbyellow drop-shadow-[0_2px_10px_rgba(251,185,36,0.3)]">Beautiful Bali</span>
            </h2>
            <p class="max-w-3xl mx-auto text-base leading-relaxed text-gray-300 md:text-lg">
                Discover the most breathtaking destinations in Indonesia's Island of the Gods
            </p>
        </div>

        <div class="swiper gallerySwiper">
            <div class="swiper-wrapper">
                <?php
                // Get gallery images from customizer
                $gallery_images = vpi_get_gallery_images();

                // Default fallback images if no customizer images set
                if (empty($gallery_images)) {
                    $gallery_images = array(
                        array(
                            'url' => home_url() . '/wp-content/uploads/2025/08/padar-viewpoint.webp',
                            'alt' => 'Tanah Lot Temple',
                            'title' => 'Iconic Sea Temple at Sunset'
                        ),
                        array(
                            'url' => home_url() . '/wp-content/uploads/2025/08/pink-beach.webp',
                            'alt' => 'Uluwatu Temple',
                            'title' => 'Clifftop Temple with Ocean Views'
                        ),
                        array(
                            'url' => home_url() . '/wp-content/uploads/2025/08/komodo-dragon.webp',
                            'alt' => 'Tegallalang Rice Terraces',
                            'title' => 'Stunning UNESCO Heritage Landscape'
                        ),
                        array(
                            'url' => home_url() . '/wp-content/uploads/2025/08/manta-ray.webp',
                            'alt' => 'Nusa Penida',
                            'title' => 'Crystal Clear Waters and Dramatic Cliffs'
                        ),
                        array(
                            'url' => home_url() . '/wp-content/uploads/2025/08/rinca-island.webp',
                            'alt' => 'Seminyak Beach',
                            'title' => 'Luxury Beachfront Destination'
                        ),
                        array(
                            'url' => home_url() . '/wp-content/uploads/2025/08/labuan-bajo.webp',
                            'alt' => 'Ubud',
                            'title' => 'Cultural Heart of Bali'
                        )
                    );
                }

                // Loop through gallery images
                foreach ($gallery_images as $image) :
                ?>
                    <div class="swiper-slide">
                        <div class="relative overflow-hidden cursor-pointer gallery-item group">
                            <div class="aspect-[16/10]">
                                <img src="<?php echo esc_url($image['url']); ?>"
                                    alt="<?php echo esc_attr($image['alt']); ?>"
                                    title="<?php echo esc_attr($image['title']); ?>"
                                    class="object-cover w-full h-full transition-transform duration-300 group-hover:scale-105" />
                                <div class="absolute inset-0 flex items-center justify-center transition-opacity duration-300 opacity-0 backdrop-blur-md bg-black/60 group-hover:opacity-100">
                                    <div class="text-center text-white">
                                        <h3 class="mb-2 text-xl font-bold"><?php echo esc_html($image['alt']); ?></h3>
                                        <p class="text-sm"><?php echo esc_html($image['title']); ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section class="relative py-12 bg-gradient-to-b from-black via-gray-900 to-black md:py-20">
    <div class="container px-4 mx-auto md:px-8">
        <div class="mb-12 text-center md:mb-16">
            <h2 class="mb-6 text-3xl font-bold text-white md:text-5xl">
                How It <span class="text-lbyellow drop-shadow-[0_2px_10px_rgba(251,185,36,0.3)]">Works</span>
            </h2>
        </div>

        <div class="grid gap-8 md:grid-cols-3">
            <div class="p-8 text-center transition-all duration-300 rounded-2xl backdrop-blur-xl bg-white/5 border border-white/10 hover:bg-white/10 hover:border-lbyellow/40">
                <div class="flex items-center justify-center w-16 h-16 mx-auto mb-6 rounded-full bg-lbyellow/20 border border-lbyellow/30">
                    <span class="text-2xl font-bold text-lbyellow">1</span>
                </div>
                <h3 class="mb-4 text-xl font-bold text-white">Choose Your Service</h3>
                <p class="text-gray-300">From private transfers to luxury car rentals, select the service that best suits your needs. We offer flexible options for every occasion.</p>
            </div>

            <div class="p-8 text-center transition-all duration-300 rounded-2xl backdrop-blur-xl bg-white/5 border border-white/10 hover:bg-white/10 hover:border-lbyellow/40">
                <div class="flex items-center justify-center w-16 h-16 mx-auto mb-6 rounded-full bg-lbyellow/20 border border-lbyellow/30">
                    <span class="text-2xl font-bold text-lbyellow">2</span>
                </div>
                <h3 class="mb-4 text-xl font-bold text-white">Easy Booking</h3>
                <p class="text-gray-300">Booking your transport with us is quick and simple. Use our online booking system or get in touch with us for personalized assistance from our team.</p>
            </div>

            <div class="p-8 text-center transition-all duration-300 rounded-2xl backdrop-blur-xl bg-white/5 border border-white/10 hover:bg-white/10 hover:border-lbyellow/40">
                <div class="flex items-center justify-center w-16 h-16 mx-auto mb-6 rounded-full bg-lbyellow/20 border border-lbyellow/30">
                    <span class="text-2xl font-bold text-lbyellow">3</span>
                </div>
                <h3 class="mb-4 text-xl font-bold text-white">Enjoy Your Luxury Journey</h3>
                <p class="text-gray-300">Our professional drivers will meet you at the designated location, ensuring your ride is comfortable, safe, and on time.</p>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="relative py-12 bg-black md:py-20">
    <div class="container px-4 mx-auto md:px-8">
        <div class="mb-12 text-center md:mb-16">
            <h2 class="mb-6 text-3xl font-bold text-white md:text-5xl">
                Customer <span class="text-lbyellow drop-shadow-[0_2px_10px_rgba(251,185,36,0.3)]">Testimonials</span>
            </h2>
        </div>

        <div class="swiper testimonialSwiper">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="p-8 transition-all duration-300 rounded-2xl backdrop-blur-xl bg-white/5 border border-white/10 hover:bg-white/10 hover:border-lbyellow/40 h-full">
                        <div class="flex items-center mb-4">
                            <i class="text-lbyellow ti ti-star-filled"></i>
                            <i class="text-lbyellow ti ti-star-filled"></i>
                            <i class="text-lbyellow ti ti-star-filled"></i>
                            <i class="text-lbyellow ti ti-star-filled"></i>
                            <i class="text-lbyellow ti ti-star-filled"></i>
                        </div>
                        <p class="mb-4 italic text-gray-300">"A flawless experience! The private chauffeur was friendly, professional, and made our trip unforgettable. Highly recommend Bali Luxury Transport!"</p>
                        <p class="font-bold text-lbyellow">– Elena D., Australia</p>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="p-8 transition-all duration-300 rounded-2xl backdrop-blur-xl bg-white/5 border border-white/10 hover:bg-white/10 hover:border-lbyellow/40 h-full">
                        <div class="flex items-center mb-4">
                            <i class="text-lbyellow ti ti-star-filled"></i>
                            <i class="text-lbyellow ti ti-star-filled"></i>
                            <i class="text-lbyellow ti ti-star-filled"></i>
                            <i class="text-lbyellow ti ti-star-filled"></i>
                            <i class="text-lbyellow ti ti-star-filled"></i>
                        </div>
                        <p class="mb-4 italic text-gray-300">"Bali Luxury Transport made our honeymoon extra special. The car was stunning, and the driver was fantastic. Couldn't have asked for a better experience!"</p>
                        <p class="font-bold text-lbyellow">– John and Maria T., USA</p>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="p-8 transition-all duration-300 rounded-2xl backdrop-blur-xl bg-white/5 border border-white/10 hover:bg-white/10 hover:border-lbyellow/40 h-full">
                        <div class="flex items-center mb-4">
                            <i class="text-lbyellow ti ti-star-filled"></i>
                            <i class="text-lbyellow ti ti-star-filled"></i>
                            <i class="text-lbyellow ti ti-star-filled"></i>
                            <i class="text-lbyellow ti ti-star-filled"></i>
                            <i class="text-lbyellow ti ti-star-filled"></i>
                        </div>
                        <p class="mb-4 italic text-gray-300">"Expert drivers and luxury vehicles made our corporate event transport seamless. Reliable, on-time, and professional service throughout. Will definitely use again!"</p>
                        <p class="font-bold text-lbyellow">– Michael S., Singapore</p>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="p-8 transition-all duration-300 rounded-2xl backdrop-blur-xl bg-white/5 border border-white/10 hover:bg-white/10 hover:border-lbyellow/40 h-full">
                        <div class="flex items-center mb-4">
                            <i class="text-lbyellow ti ti-star-filled"></i>
                            <i class="text-lbyellow ti ti-star-filled"></i>
                            <i class="text-lbyellow ti ti-star-filled"></i>
                            <i class="text-lbyellow ti ti-star-filled"></i>
                            <i class="text-lbyellow ti ti-star-filled"></i>
                        </div>
                        <p class="mb-4 italic text-gray-300">"The VIP airport transfer was perfect! Driver was waiting with a sign, helped with luggage, and the car was immaculate. Best way to start our Bali vacation!"</p>
                        <p class="font-bold text-lbyellow">– Sarah K., United Kingdom</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="relative py-12 bg-gradient-to-b from-black via-gray-900 to-black md:py-20">
    <div class="container px-4 mx-auto md:px-8">
        <div class="mb-12 text-center md:mb-16">
            <h2 class="mb-6 text-3xl font-bold text-white md:text-5xl">
                Frequently Asked <span class="text-lbyellow drop-shadow-[0_2px_10px_rgba(251,185,36,0.3)]">Questions</span>
            </h2>
        </div>

        <div class="max-w-3xl mx-auto space-y-4" id="faqAccordion">
            <div class="overflow-hidden transition-all duration-300 rounded-2xl backdrop-blur-xl bg-white/5 border border-white/10 hover:border-lbyellow/40 faq-item">
                <button class="flex items-center justify-between w-full p-6 text-left faq-trigger" onclick="toggleFaq(this)">
                    <h3 class="text-lg font-bold text-lbyellow">How do I book my transport?</h3>
                    <i class="text-xl transition-transform duration-300 ti ti-chevron-down text-lbyellow faq-icon"></i>
                </button>
                <div class="faq-content" style="max-height: 0; overflow: hidden; transition: max-height 0.3s ease-out;">
                    <p class="px-6 pb-6 text-gray-300">Booking is easy through our website. Select the service you need and choose your preferred date and time. Alternatively, contact us directly via WhatsApp for personalized bookings.</p>
                </div>
            </div>

            <div class="overflow-hidden transition-all duration-300 rounded-2xl backdrop-blur-xl bg-white/5 border border-white/10 hover:border-lbyellow/40 faq-item">
                <button class="flex items-center justify-between w-full p-6 text-left faq-trigger" onclick="toggleFaq(this)">
                    <h3 class="text-lg font-bold text-lbyellow">Are the vehicles equipped with Wi-Fi?</h3>
                    <i class="text-xl transition-transform duration-300 ti ti-chevron-down text-lbyellow faq-icon"></i>
                </button>
                <div class="faq-content" style="max-height: 0; overflow: hidden; transition: max-height 0.3s ease-out;">
                    <p class="px-6 pb-6 text-gray-300">Yes, all our luxury vehicles come with high-speed Wi-Fi for your convenience.</p>
                </div>
            </div>

            <div class="overflow-hidden transition-all duration-300 rounded-2xl backdrop-blur-xl bg-white/5 border border-white/10 hover:border-lbyellow/40 faq-item">
                <button class="flex items-center justify-between w-full p-6 text-left faq-trigger" onclick="toggleFaq(this)">
                    <h3 class="text-lg font-bold text-lbyellow">Can I rent a car for more than one day?</h3>
                    <i class="text-xl transition-transform duration-300 ti ti-chevron-down text-lbyellow faq-icon"></i>
                </button>
                <div class="faq-content" style="max-height: 0; overflow: hidden; transition: max-height 0.3s ease-out;">
                    <p class="px-6 pb-6 text-gray-300">Absolutely! We offer daily and extended rentals to suit your travel needs.</p>
                </div>
            </div>

            <div class="overflow-hidden transition-all duration-300 rounded-2xl backdrop-blur-xl bg-white/5 border border-white/10 hover:border-lbyellow/40 faq-item">
                <button class="flex items-center justify-between w-full p-6 text-left faq-trigger" onclick="toggleFaq(this)">
                    <h3 class="text-lg font-bold text-lbyellow">What should I do if my flight is delayed?</h3>
                    <i class="text-xl transition-transform duration-300 ti ti-chevron-down text-lbyellow faq-icon"></i>
                </button>
                <div class="faq-content" style="max-height: 0; overflow: hidden; transition: max-height 0.3s ease-out;">
                    <p class="px-6 pb-6 text-gray-300">We monitor flight arrivals and adjust our pickup times accordingly. Just let us know if your schedule changes, and we'll take care of the rest.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function toggleFaq(button) {
    const faqItem = button.parentElement;
    const content = faqItem.querySelector('.faq-content');
    const icon = button.querySelector('.faq-icon');
    const isOpen = content.style.maxHeight && content.style.maxHeight !== '0px';

    // Close all other FAQ items
    document.querySelectorAll('.faq-item').forEach(item => {
        const itemContent = item.querySelector('.faq-content');
        const itemIcon = item.querySelector('.faq-icon');
        itemContent.style.maxHeight = '0px';
        itemIcon.style.transform = 'rotate(0deg)';
        item.classList.remove('bg-white/10');
    });

    // Toggle current item
    if (!isOpen) {
        content.style.maxHeight = content.scrollHeight + 'px';
        icon.style.transform = 'rotate(180deg)';
        faqItem.classList.add('bg-white/10');
    }
}
</script>

<!-- Car Hire Section -->
<section class="relative py-4 bg-gradient-to-b from-black via-gray-900 to-black md:py-8">
    <div class="container px-4 mx-auto md:px-8">
        <div class="mb-12 text-center md:mb-16">
            <h2 class="mb-6 text-3xl font-bold leading-tight md:text-4xl">
                Luxury Car Hire Bali –
                <span class="block text-lbyellow drop-shadow-[0_2px_10px_rgba(251,185,36,0.3)]">Premium Comfort & Elegance for Your Island Journey</span>
            </h2>

            <div class="max-w-4xl mx-auto space-y-4 text-base leading-relaxed text-gray-300 md:text-lg">
                <p>
                    Experience the enchanting beauty of Bali in unparalleled comfort and sophistication with our premium car rental services. Our exclusive luxury fleet features top-tier SUVs and premium vehicles, all accompanied by professional, English-speaking chauffeurs who know Bali's hidden gems inside out.
                </p>
            </div>
        </div>

        <!-- Car Rental API Section -->
        <?php
        $api_url = 'https://balipremiumtrip.com/en/wp-json/rent-car/bpt/car-category/mini-cooper';
        $response = wp_remote_get($api_url, array(
            'timeout' => 10,
            'headers' => array(
                'Accept' => 'application/json',
                'Content-Type' => 'application/json'
            )
        ));

        if (!is_wp_error($response) && wp_remote_retrieve_response_code($response) === 200) {
            $body = wp_remote_retrieve_body($response);
            $data = json_decode($body, true);

            if (isset($data['success']) && $data['success'] && !empty($data['data']['cars']['data'])) {
                $cars = $data['data']['cars']['data'];
        ?>
                <div class="swiper carSwiper">
                    <div class="swiper-wrapper">
                        <?php foreach ($cars as $car): ?>
                            <div class="swiper-slide">
                                <div
                                    class="overflow-hidden transition-all duration-300 rounded-2xl backdrop-blur-xl bg-white/5 border border-white/10 hover:bg-white/10 hover:border-lbyellow/40 hover:shadow-[0_8px_32px_0_rgba(251,185,36,0.2)]">
                                    <div class="relative">
                                        <img src="<?php echo esc_url($car['image_url'] ?? ''); ?>"
                                            alt="<?php echo esc_attr($car['title'] ?? 'Car Image'); ?>"
                                            class="object-cover w-full h-48 md:h-60" loading="lazy" />

                                        <?php if (!empty($car['badge_name'])): ?>
                                            <div class="absolute top-3 left-3">
                                                <span class="px-3 py-1 text-xs font-semibold text-black bg-lbyellow">
                                                    <?php echo esc_html($car['badge_name']); ?>
                                                </span>
                                            </div>
                                        <?php endif; ?>

                                        <?php if (!empty($car['year'])): ?>
                                            <div class="absolute top-3 right-3">
                                                <span class="px-3 py-1 text-xs font-semibold text-white bg-black/70">
                                                    <?php echo esc_html($car['year']); ?>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="p-6">
                                        <h3 class="mb-4 text-lg font-semibold text-lbyellow line-clamp-2">
                                            <?php echo esc_html($car['title'] ?? 'No Title'); ?>
                                        </h3>

                                        <div class="grid grid-cols-2 gap-3 mb-6 text-sm text-gray-300">
                                            <div class="flex items-center">
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                                    </path>
                                                </svg>
                                                <?php echo esc_html($car['seat'] ?? '4'); ?> Seats
                                            </div>
                                            <div class="flex items-center">
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                                    </path>
                                                </svg>
                                                <?php echo esc_html($car['transmission_label'] ?? 'Manual'); ?>
                                            </div>
                                            <div class="flex items-center">
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                                    </path>
                                                </svg>
                                                <?php echo esc_html($car['luggage'] ?? '2'); ?> Luggage
                                            </div>
                                            <div class="flex items-center">
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path>
                                                </svg>
                                                <?php echo esc_html($car['doors'] ?? '4'); ?> Doors
                                            </div>
                                        </div>

                                        <?php
                                        $car_title = $car['title'] ?? 'Car';
                                        $whatsapp_message = "Hello Bali Luxury Transport, I want to rent " . $car_title . " in Bali";
                                        $whatsapp_url = "https://wa.me/13433085309?text=" . urlencode($whatsapp_message);
                                        ?>
                                        <a href="<?php echo esc_url($whatsapp_url); ?>"
                                            class="block w-full px-4 py-3 font-semibold text-center text-black transition-all duration-300 bg-lbyellow hover:bg-yellow-500"
                                            target="_blank" rel="noopener noreferrer">
                                            Book Now
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
        <?php
            }
        }
        ?>
    </div>
</section>

<!-- Car Rental Labuan Bajo Section -->
<section class="py-4 bg-black md:py-8">
    <div class="container px-4 mx-auto md:px-8">
        <div class="mb-12 text-center md:mb-16">
            <h2 class="mb-6 text-3xl font-bold leading-tight md:text-4xl">
                Premium Car Rental Labuan Bajo –
                <span class="block text-lbyellow">Luxury Transportation for Komodo Adventures</span>
            </h2>

            <div class="max-w-4xl mx-auto space-y-4 text-base leading-relaxed text-gray-300 md:text-lg">
                <p>
                    Extend your wellness journey beyond Bali with our premium car rental service in Labuan Bajo. Perfect for medical travelers seeking recovery time in nature, explore Komodo National Park and Flores Island in comfort with luxury SUVs and spacious MPVs. Our fleet features professional drivers and comprehensive insurance, ideal for guests combining medical tourism with adventure experiences.
                </p>
            </div>
        </div>

        <!-- Car Rental from Komodo Luxury -->
        <?php render_car_rental_slider(); ?>
    </div>
</section>

<section class="py-4 bg-gray-900 md:py-8">
    <div class="container px-4 mx-auto md:px-8">

        <div class="my-8 text-center md:my-10">
            <h2 class="mb-6 text-2xl font-bold leading-tight text-white md:text-3xl">
                Discover Amazing Destinations in Indonesia
            </h2>
            <?php render_destination_slider(); ?>
        </div>
    </div>
</section>

<!-- Packages Section -->
<section class="py-4 bg-black md:py-8">
    <div class="container px-4 mx-auto md:px-8">

        <div class="mb-12 text-center md:mb-16">
            <h2 class="mb-6 text-2xl font-bold leading-tight text-white md:text-3xl">
                Experience the Wonders of Komodo Island with Open Trip Packages
            </h2>
            <?php render_boat_slider_clean(); ?>
        </div>
    </div>
</section>

<!-- Final CTA -->
<section class="relative py-16 overflow-hidden md:py-24" id="contact">
    <?php
    $cta_bg_img = get_theme_mod('cta_background_image');
    if (empty($cta_bg_img)) {
        $cta_bg_img = home_url() . '/wp-content/uploads/2025/08/padar-sunset.webp';
    }
    ?>
    <div class="absolute inset-0 opacity-20">
        <img src="<?php echo esc_url($cta_bg_img); ?>"
            alt="Bali Luxury Transport - Book Now"
            title="Book Your Luxury Transport Today"
            class="object-cover w-full h-full">
    </div>
    <div class="absolute inset-0 bg-gradient-to-r via-black/60 to-black/[0.8]" style="--tw-bg-opacity: 0.8"></div>

    <div class="container relative z-10 px-4 mx-auto text-center">
        <h2 class="mb-6 text-3xl font-bold text-white md:text-5xl">
            Book Your Luxury
            <span class="block text-lbyellow">Transport Today</span>
        </h2>
        <p class="max-w-2xl mx-auto mb-8 text-base leading-relaxed text-gray-300 md:text-lg">
            Ready to experience Bali like never before? Book your luxury transport with Bali Luxury Transport and indulge in a seamless, VIP experience.
        </p>
        <a href="https://wa.me/13433085309?text=Hello%20Bali%20Luxury%20Transport%2C%20I%27m%20ready%20to%20book%20my%20luxury%20transport"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-block px-8 py-4 text-lg font-bold text-black transition-all duration-300 transform bg-lbyellow hover:bg-yellow-500 hover:scale-105">
            Book Your Luxury Transport <i class="ml-2 text-black ti ti-arrow-right"></i>
        </a>
    </div>
</section>

<?php get_template_part('templates/footer'); ?>