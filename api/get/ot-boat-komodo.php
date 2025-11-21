<?php 
/**
 * Fetch boat data from API
 */
function get_boat_data() {
    $api_url = 'https://www.komodoluxury.com/wp-json/boats/ot/komodo';
    
    $response = wp_remote_get($api_url, array(
        'timeout' => 10,
        'headers' => array(
            'Accept' => 'application/json',
            'Content-Type' => 'application/json'
        )
    ));

    // Handle errors
    if (is_wp_error($response)) {
        return array('error' => 'Unable to load boat data: ' . $response->get_error_message());
    }

    $http_code = wp_remote_retrieve_response_code($response);
    if ($http_code !== 200) {
        return array('error' => 'API returned error code: ' . $http_code);
    }

    $body = wp_remote_retrieve_body($response);

    if (empty($body)) {
        return array('error' => 'Empty response from API');
    }

    // Check if response is HTML instead of JSON
    if (strpos($body, '<!DOCTYPE') !== false || strpos($body, '<html') !== false) {
        return array('error' => 'API returned HTML instead of JSON. Check API endpoint.');
    }

    $data = json_decode($body, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        return array('error' => 'JSON decode error: ' . json_last_error_msg());
    }

    if (!is_array($data) || !isset($data['success']) || !$data['success'] || empty($data['data'])) {
        return array('error' => 'No boats found or API error.');
    }

    return array('success' => true, 'data' => $data['data']);
}

/**
 * Generate WhatsApp booking URL
 */
function generate_whatsapp_url($item_title, $message_template) {
    $whatsapp_message = str_replace('{ITEM_TITLE}', $item_title, $message_template);
    return "https://wa.me/6281139414563?text=" . urlencode($whatsapp_message);
}

/**
 * Simple version without debugging (use this once everything works)
 */
function render_boat_slider_clean() {
    $boat_data = get_boat_data();
    
    if (isset($boat_data['error'])) {
        echo '<p>' . esc_html($boat_data['error']) . '</p>';
        return;
    }
    
    $boats = $boat_data['data'];
    if (!is_array($boats)) {
        echo '<p>Boats data is not an array</p>';
        return;
    }
    ?>

<div class="w-full mx-auto">
    <div class="swiper boatSwiper">
        <div class="swiper-wrapper">
            <?php foreach ($boats as $boat) : ?>
            <?php if (!is_array($boat)) continue; ?>
            <div class="swiper-slide">
                <div
                    class="h-full overflow-hidden transition-all duration-500 bg-gray-900 border group border-lbyellow/20 hover:border-lbyellow/40 hover:-translate-y-2">
                    <!-- Image Container -->
                    <div class="relative overflow-hidden">
                        <div class="aspect-[4/3]">
                            <img src="<?php echo esc_url($boat['image_url'] ?? ''); ?>"
                                alt="<?php echo esc_attr($boat['title'] ?? ''); ?>"
                                class="object-cover w-full h-full transition-transform duration-500 group-hover:scale-105"
                                loading="lazy" />
                        </div>

                        <!-- Overlay on hover -->
                        <div
                            class="absolute inset-0 transition-opacity duration-300 opacity-0 bg-black/30 group-hover:opacity-100">
                        </div>

                        <!-- Badge -->
                        <div class="absolute top-3 left-3">
                            <span class="px-3 py-1 text-xs font-semibold text-black bg-lbyellow">
                                Open Trip
                            </span>
                        </div>
                    </div>

                    <!-- Content Container -->
                    <div class="flex flex-col h-48 p-6 md:h-52">
                        <!-- Title and Link -->
                        <div class="flex-1">
                            <a target="_blank" href="<?php echo esc_url($boat['permalink'] ?? ''); ?>"
                                class="block transition-colors duration-300 group-hover:text-lbyellow">
                                <h3 class="mb-3 text-lg font-semibold leading-tight text-white md:text-xl line-clamp-2">
                                    <?php echo esc_html($boat['title'] ?? ''); ?>
                                </h3>
                            </a>

                            <!-- Price -->
                            <div class="mb-6">
                                <p class="text-xl font-medium md:text-2xl text-lbyellow">
                                    <?php echo esc_html($boat['original_price_text'] ?? 'Ask For Price'); ?>
                                </p>
                            </div>
                        </div>

                        <!-- Book Now Button -->
                        <?php 
                        $whatsapp_url = generate_whatsapp_url(
                            $boat['title'] ?? 'Boat',
                            'Hello Visit Padar Island, I want to book Open Trip 3D2N in Labuan Bajo with {ITEM_TITLE}'
                        );
                        ?>
                        <a href="<?php echo esc_url($whatsapp_url); ?>"
                            class="relative flex items-center justify-center px-6 py-3 overflow-hidden font-semibold text-black transition-all duration-300 transform group/btn bg-lbyellow hover:bg-yellow-500 hover:scale-105"
                            target="_blank" rel="noopener noreferrer">
                            <span class="relative z-10 flex items-center text-black">
                                Book Now
                                <svg class="w-4 h-4 ml-2 transition-transform duration-300 group-hover/btn:translate-x-1"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                </svg>
                            </span>
                            <div
                                class="absolute inset-0 transition-transform duration-300 origin-left transform scale-x-0 bg-yellow-500 group-hover/btn:scale-x-100">
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Navigation -->
        <div class="swiper-button-next !text-lbyellow after:!text-base md:after:!text-xl"></div>
        <div class="swiper-button-prev !text-lbyellow after:!text-base md:after:!text-xl"></div>
    </div>
</div>

<style>
.boatSwiper .swiper-button-next,
.boatSwiper .swiper-button-prev {
    color: rgb(255, 203, 48);
    margin-top: -22px;
}

.boatSwiper .swiper-button-next:after,
.boatSwiper .swiper-button-prev:after {
    font-size: 20px;
    font-weight: 600;
}

.boatSwiper .swiper-pagination-bullet {
    background: rgba(255, 203, 48, 0.3);
    opacity: 1;
}

.boatSwiper .swiper-pagination-bullet-active {
    background: rgb(255, 203, 48);
}

/* Enhanced mobile interactions */
@media (hover: none) {
    .group:hover .group-hover\:scale-105 {
        transform: scale(1);
    }

    .hover\:scale-105:hover {
        transform: scale(1);
    }
}

/* Better mobile spacing */
@media (max-width: 768px) {

    .boatSwiper .swiper-button-next,
    .boatSwiper .swiper-button-prev {
        display: none;
    }

    .boatSwiper {
        padding: 20px 0 40px 0;
    }
}
</style>
<?php
}