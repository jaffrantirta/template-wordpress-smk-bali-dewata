<?php 
/**
 * Fetch rent car data from Komodo Luxury API
 */
function get_rent_car_data() {
    $api_url = 'https://komodoluxury.com/wp-json/rent/v1/cars';
    
    $response = wp_remote_get($api_url, array(
        'timeout' => 10,
        'headers' => array(
            'Accept' => 'application/json',
            'Content-Type' => 'application/json'
        )
    ));

    // Handle errors
    if (is_wp_error($response)) {
        return array('error' => 'Unable to load car rental data: ' . $response->get_error_message());
    }

    $http_code = wp_remote_retrieve_response_code($response);
    if ($http_code !== 200) {
        return array('error' => 'API returned error code: ' . $http_code);
    }

    $body = wp_remote_retrieve_body($response);

    if (empty($body)) {
        return array('error' => 'Empty response from API');
    }

    // Extract JSON from response (handle cases where HTML is prepended)
    $json_start = strpos($body, '{');
    if ($json_start !== false) {
        $body = substr($body, $json_start);
    }

    // Check if response is HTML instead of JSON
    if (strpos($body, '<!DOCTYPE') !== false || strpos($body, '<html') !== false) {
        return array('error' => 'API returned HTML instead of JSON. Check API endpoint.');
    }

    $data = json_decode($body, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        return array('error' => 'JSON decode error: ' . json_last_error_msg());
    }

    if (!is_array($data)) {
        return array('error' => 'API response is not a valid array.');
    }

    // Check if API response has expected structure
    if (isset($data['success']) && isset($data['data'])) {
        // API returns {"success": true, "data": [...]}
        if ($data['success'] && is_array($data['data'])) {
            return array('success' => true, 'data' => $data['data']);
        } else {
            return array('error' => 'API returned unsuccessful response or invalid data structure.');
        }
    } else if (is_array($data) && !empty($data)) {
        // API returns array directly
        return array('success' => true, 'data' => $data);
    } else {
        return array('error' => 'No rental cars found or invalid API response.');
    }
}

/**
 * Generate WhatsApp booking URL for car rental
 */
function generate_car_whatsapp_url($car_title, $message_template) {
    $whatsapp_message = str_replace('{CAR_TITLE}', $car_title, $message_template);
    return "https://wa.me/13433085309?text=" . urlencode($whatsapp_message);
}

/**
 * Format car rates for display
 */
function format_car_rates($rates) {
    $rate_labels = array(
        'tour' => ' Goa Rangko Tour',
        '12h' => ' Full Day/12 Hours',
        '6h' => ' Half Day/6 Hours',
        '3h' => '3 Hours',
        'oneway' => 'One Way',
        '8h' => '8 Hours',
        '10h' => '10 Hours',
        '24h' => '24 Hours',
    );
    
    $formatted_rates = array();
    // Loop through rate_labels to maintain the desired order
    foreach ($rate_labels as $duration => $label) {
        if (isset($rates[$duration]) && !empty($rates[$duration]) && $rates[$duration] !== "0") {
            $formatted_rates[] = array(
                'duration' => $label,
                'price' => 'IDR ' . number_format(intval($rates[$duration]), 0, ',', '.')
            );
        }
    }
    
    return $formatted_rates;
}

/**
 * Render car rental slider
 */
function render_car_rental_slider() {
    $car_data = get_rent_car_data();
    
    if (isset($car_data['error'])) {
        echo '<p>' . esc_html($car_data['error']) . '</p>';
        return;
    }
    
    $cars = $car_data['data'];
    if (!is_array($cars)) {
        echo '<p>Car rental data is not an array</p>';
        return;
    }
    ?>

<div class="w-full mx-auto">
    <div class="swiper carRentKomodoSwiper">
        <div class="swiper-wrapper">
            <?php foreach ($cars as $car) : ?>
                <?php if (!is_array($car)) continue; ?>
            <div class="swiper-slide">
                <div
                    class="h-full overflow-hidden transition-all duration-500 bg-gray-900 border group border-lbyellow/20 hover:border-lbyellow/40 hover:-translate-y-2">
                    <!-- Image Container -->
                    <div class="relative overflow-hidden">
                        <div class="aspect-[4/3]">
                            <img src="<?php echo esc_url($car['image_url'] ?? ''); ?>"
                                alt="<?php echo esc_attr($car['title'] ?? ''); ?>"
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
                                Labuan Bajo
                            </span>
                        </div>
                        
                    </div>

                    <!-- Content Container -->
                    <div class="flex flex-col p-6">
                        <!-- Title and Link -->
                        <div class="mb-4">
                            <a target="_blank" 
                               href="https://www.komodoluxury.com/services/luxury-transport-komodo/"
                                class="block transition-colors duration-300 group-hover:text-lbyellow">
                                <h3 class="mb-2 text-lg font-semibold leading-tight text-white md:text-xl line-clamp-2">
                                    <?php echo esc_html($car['title'] ?? ''); ?>
                                </h3>
                            </a>
                        </div>

                        <!-- Car Specifications -->
                        <div class="mb-4">
                            <div class="grid grid-cols-2 gap-2 text-xs text-gray-300">
                                <?php if (!empty($car['seat'])): ?>
                                    <div class="flex items-center justify-center w-full p-2 rounded bg-gray-800/50">
                                        <i class="w-4 h-4 mr-2 text-lbyellow ti ti-users"></i>
                                        <span><?php echo esc_html($car['seat']); ?> Seats</span>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if (!empty($car['transmission'])): ?>
                                    <div class="flex items-center justify-center w-full p-2 rounded bg-gray-800/50">
                                        <i class="w-4 h-4 mr-2 text-lbyellow ti ti-settings"></i>
                                        <span><?php echo esc_html($car['transmission']); ?></span>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if (!empty($car['luggage'])): ?>
                                    <div class="flex items-center justify-center w-full p-2 rounded bg-gray-800/50">
                                        <i class="w-4 h-4 mr-2 text-lbyellow ti ti-luggage"></i>
                                        <span><?php echo esc_html($car['luggage']); ?></span>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if (!empty($car['doors'])): ?>
                                    <div class="flex items-center justify-center w-full p-2 rounded bg-gray-800/50">
                                        <i class="w-4 h-4 mr-2 text-lbyellow ti ti-door"></i>
                                        <span><?php echo esc_html($car['doors']); ?> Doors</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Rates -->
                        <?php if (!empty($car['rates'])): ?>
                            <div class="flex-1 mb-4">
                                <h4 class="mb-3 text-sm font-semibold text-lbyellow">Price Options:</h4>
                                <div class="space-y-2 text-sm text-gray-300">
                                    <?php 
                                    $formatted_rates = format_car_rates($car['rates']);
                                    foreach ($formatted_rates as $rate):
                                    ?>
                                        <div class="flex items-center justify-between py-1 border-b border-gray-700/50">
                                            <span class="text-gray-300"><?php echo esc_html($rate['duration']); ?></span>
                                            <span class="font-semibold text-lbyellow"><?php echo esc_html($rate['price']); ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Book Now Button -->
                        <?php 
                        $whatsapp_url = generate_car_whatsapp_url(
                            $car['title'] ?? 'Car',
                            'Hello Visit Padar Island, I want to rent {CAR_TITLE} in Labuan Bajo.'
                        );
                        ?>
                        <a href="<?php echo esc_url($whatsapp_url); ?>"
                            class="relative flex items-center justify-center px-6 py-3 overflow-hidden font-semibold text-black transition-all duration-300 transform group/btn bg-lbyellow hover:bg-yellow-500 hover:scale-105"
                            target="_blank" rel="noopener noreferrer">
                            <span class="relative z-10 flex items-center text-black">
                                Book Now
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
    </div>
</div>

<?php
}