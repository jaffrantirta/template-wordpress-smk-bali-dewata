<?php 
/**
 * Fetch destination data from API
 */
function get_destination_data() {
    $api_url = 'https://komodoluxury.com/wp-json/destination/v1/list';
    
    $response = wp_remote_get($api_url, array(
        'timeout' => 10,
        'headers' => array(
            'Accept' => 'application/json',
            'Content-Type' => 'application/json'
        )
    ));

    // Handle errors
    if (is_wp_error($response)) {
        return array('error' => 'Unable to load destination data: ' . $response->get_error_message());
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
        return array('error' => 'No destinations found or API error.');
    }

    return array('success' => true, 'data' => $data['data']);
}

/**
 * Render destination slider
 */
function render_destination_slider() {
    $destination_data = get_destination_data();
    
    if (isset($destination_data['error'])) {
        echo '<p>' . esc_html($destination_data['error']) . '</p>';
        return;
    }
    
    $destinations = $destination_data['data'];
    if (!is_array($destinations)) {
        echo '<p>Destinations data is not an array</p>';
        return;
    }
    ?>

<div class="w-full mx-auto">
    <div class="swiper destinationSwiper">
        <div class="swiper-wrapper">
            <?php foreach ($destinations as $destination) : ?>
            <?php if (!is_array($destination)) continue; ?>
            <div class="swiper-slide">
                <div
                    class="h-full overflow-hidden transition-all duration-500 bg-gray-900 border group border-lbyellow/20 hover:border-lbyellow/40 hover:-translate-y-2">
                    <!-- Image Container -->
                    <div class="relative overflow-hidden">
                        <div class="aspect-[4/3]">
                            <img src="<?php echo esc_url($destination['featured_image'] ?? ''); ?>"
                                alt="<?php echo esc_attr($destination['title'] ?? ''); ?>"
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
                                Destination
                            </span>
                        </div>
                    </div>

                    <!-- Content Container -->
                    <div class="flex flex-col h-40 p-6 md:h-40">
                        <!-- Title and Link -->
                            <h3 class="mb-6 text-lg font-semibold leading-tight text-white md:text-xl line-clamp-2">
                                <?php echo esc_html($destination['title'] ?? ''); ?>
                            </h3>

                        <!-- View Detail Button -->
                        <a href="<?php echo esc_url($destination['url'] ?? ''); ?>"
                            class="relative flex items-center justify-center px-6 py-3 overflow-hidden font-semibold text-black transition-all duration-300 transform group/btn bg-lbyellow hover:bg-yellow-500 hover:scale-105"
                            target="_blank" rel="noopener noreferrer">
                            <span class="relative z-10 flex items-center text-black">
                                View Detail
                                <i class="w-4 h-4 ml-2 text-black transition-transform duration-300 ti ti-arrow-right group-hover/btn:translate-x-1"></i>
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
.destinationSwiper .swiper-button-next,
.destinationSwiper .swiper-button-prev {
    color: rgb(255, 203, 48);
    margin-top: -22px;
}

.destinationSwiper .swiper-button-next:after,
.destinationSwiper .swiper-button-prev:after {
    font-size: 20px;
    font-weight: 600;
}

.destinationSwiper .swiper-pagination-bullet {
    background: rgba(255, 203, 48, 0.3);
    opacity: 1;
}

.destinationSwiper .swiper-pagination-bullet-active {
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

    .destinationSwiper .swiper-button-next,
    .destinationSwiper .swiper-button-prev {
        display: none;
    }

    .destinationSwiper {
        padding: 20px 0 40px 0;
    }
}
</style>
<?php
}