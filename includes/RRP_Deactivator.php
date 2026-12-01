<?php
namespace RoyalRecruitPress; // <-- নিশ্চিত করুন এই নেমস্পেসটি উপস্থিত আছে

if ( ! defined( 'WPINC' ) ) {
    die; 
}

/**
 * Fired during plugin deactivation.
 * This class defines all code necessary to run during the plugin's deactivation.
 */
class RRP_Deactivator {

    /**
     * Deactivator hook function.
     */
    public static function deactivate() {
        // আপনার ডিঅ্যাক্টিভেশন লজিক এখানে থাকবে (যেমন: অপশন মুছে ফেলা, রিরাইট রুলস ফ্লাশ করা)
    }

}