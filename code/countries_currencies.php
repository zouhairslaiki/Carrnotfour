<?php
function getCountriesWithCurrencies() {
    return [
        'FR' => ['name' => 'France', 'currency' => 'EUR', 'symbol' => '€'],
        'US' => ['name' => 'United States', 'currency' => 'USD', 'symbol' => '$'],
        'GB' => ['name' => 'United Kingdom', 'currency' => 'GBP', 'symbol' => '£'],
        'SA' => ['name' => 'Saudi Arabia / المملكة العربية السعودية', 'currency' => 'SAR', 'symbol' => 'ر.س'],
        'AE' => ['name' => 'United Arab Emirates / الإمارات', 'currency' => 'AED', 'symbol' => 'د.إ'],
        'MA' => ['name' => 'Maroc / Morocco', 'currency' => 'MAD', 'symbol' => 'DH'],
        'TN' => ['name' => 'Tunisie / Tunisia', 'currency' => 'TND', 'symbol' => 'د.ت'],
        'DZ' => ['name' => 'Algérie / Algeria', 'currency' => 'DZD', 'symbol' => 'د.ج'],
        'EG' => ['name' => 'Egypt / مصر', 'currency' => 'EGP', 'symbol' => 'ج.م'],
        'CA' => ['name' => 'Canada', 'currency' => 'CAD', 'symbol' => 'C$'],
        'AU' => ['name' => 'Australia', 'currency' => 'AUD', 'symbol' => 'A$'],
        'JP' => ['name' => 'Japan', 'currency' => 'JPY', 'symbol' => '¥'],
        'CN' => ['name' => 'China', 'currency' => 'CNY', 'symbol' => '¥'],
        'IN' => ['name' => 'India', 'currency' => 'INR', 'symbol' => '₹'],
        'BR' => ['name' => 'Brazil', 'currency' => 'BRL', 'symbol' => 'R$'],
        'MX' => ['name' => 'Mexico', 'currency' => 'MXN', 'symbol' => '$'],
        'CH' => ['name' => 'Switzerland', 'currency' => 'CHF', 'symbol' => 'CHF'],
        'SE' => ['name' => 'Sweden', 'currency' => 'SEK', 'symbol' => 'kr'],
        'NO' => ['name' => 'Norway', 'currency' => 'NOK', 'symbol' => 'kr'],
        'DK' => ['name' => 'Denmark', 'currency' => 'DKK', 'symbol' => 'kr'],
        'PL' => ['name' => 'Poland', 'currency' => 'PLN', 'symbol' => 'zł'],
        'TR' => ['name' => 'Turkey / Türkiye', 'currency' => 'TRY', 'symbol' => '₺'],
        'ZA' => ['name' => 'South Africa', 'currency' => 'ZAR', 'symbol' => 'R'],
        'KR' => ['name' => 'South Korea', 'currency' => 'KRW', 'symbol' => '₩'],
        'SG' => ['name' => 'Singapore', 'currency' => 'SGD', 'symbol' => 'S$'],
        'NZ' => ['name' => 'New Zealand', 'currency' => 'NZD', 'symbol' => 'NZ$'],
        'AR' => ['name' => 'Argentina', 'currency' => 'ARS', 'symbol' => '$'],
        'CL' => ['name' => 'Chile', 'currency' => 'CLP', 'symbol' => '$'],
        'CO' => ['name' => 'Colombia', 'currency' => 'COP', 'symbol' => '$'],
        'PE' => ['name' => 'Peru', 'currency' => 'PEN', 'symbol' => 'S/'],
    ];
}

function getExchangeRates() {
    return [
        'EUR' => 1.00,
        'USD' => 1.10,
        'GBP' => 0.86,
        'SAR' => 4.12,
        'AED' => 4.04,
        'MAD' => 10.85,
        'TND' => 3.42,
        'DZD' => 148.50,
        'EGP' => 33.95,
        'CAD' => 1.47,
        'AUD' => 1.63,
        'JPY' => 157.50,
        'CNY' => 7.85,
        'INR' => 91.20,
        'BRL' => 5.42,
        'MXN' => 18.75,
        'CHF' => 0.95,
        'SEK' => 11.35,
        'NOK' => 11.58,
        'DKK' => 7.46,
        'PLN' => 4.35,
        'TRY' => 35.50,
        'ZAR' => 20.15,
        'KRW' => 1445.00,
        'SGD' => 1.46,
        'NZD' => 1.78,
        'ARS' => 895.00,
        'CLP' => 975.00,
        'COP' => 4320.00,
        'PEN' => 4.12,
    ];
}

function convertCurrency($amount, $fromCurrency, $toCurrency) {
    $rates = getExchangeRates();
    
    if (!isset($rates[$fromCurrency]) || !isset($rates[$toCurrency])) {
        return $amount;
    }
    
    $inEUR = $amount / $rates[$fromCurrency];
    $converted = $inEUR * $rates[$toCurrency];
    
    return $converted;
}

function formatPrice($amount, $currency) {
    $countries = getCountriesWithCurrencies();
    $symbol = '€'; 
    
    foreach ($countries as $data) {
        if ($data['currency'] === $currency) {
            $symbol = $data['symbol'];
            break;
        }
    }
    
 
    $decimals = in_array($currency, ['JPY', 'KRW']) ? 0 : 2;
    
    return $symbol . number_format($amount, $decimals);
}
?>
