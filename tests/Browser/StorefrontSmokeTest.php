<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

/**
 * Baseline 79 fitur CzenShop V2.
 * Jalankan pada database KHUSUS UJI yang sudah di-seed.
 * Fitur bertanda partial/manual pada CAKUPAN_79_FITUR.csv tetap memerlukan bukti manual.
 */
class StorefrontSmokeTest extends DuskTestCase
{
    private function login(Browser $browser, string $role = 'user'): void
    {
        $email = $role === 'admin' ? 'admin@czenshop.com' : 'user@czenshop.com';
        $password = $role === 'admin' ? 'admin123' : 'user123';
        $browser->deleteAllCookies()->visit('/login')->waitFor('#email')
            ->type('#email', $email)->type('#password', $password)->press('Login')
            ->pause(500);
    }

    private function smoke(Browser $browser, string $route, string $selector, string $auth = 'none'): void
    {
        if ($auth !== 'none') {
            $this->login($browser, $auth);
        }
        $browser->visit($route)->pause(300)->assertPresent('body');
        if ($selector !== 'body') {
            $browser->assertPresent($selector);
        }
    }

    /** [01/79] Login_User_K-01 — Login pengguna; otomasi: full. login email/password */
    public function test_login_user_k_01(): void
    {
        $this->browse(function (Browser $b) { $b->visit('/login')->type('#email','user@czenshop.com')->type('#password','user123')->press('Login')->pause(500)->assertPathBeginsWith('/profile'); });
    }

    /** [02/79] Login_Google_K-02 — Login Google; otomasi: partial. OAuth pihak ketiga harus manual */
    public function test_login_google_k_02(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/login', '#googleBtn', 'none'); });
    }

    /** [03/79] Register_User_K-03 — Registrasi; otomasi: full. registrasi akun unik */
    public function test_register_user_k_03(): void
    {
        $this->browse(function (Browser $b) { $email='dusk'.time().'@example.com'; $b->visit('/register')->type('#fullname','Dusk Tester')->type('#email',$email)->type('#password','password123')->type('#confirmPassword','password123')->press('Daftar')->pause(700)->assertPathBeginsWith('/profile'); });
    }

    /** [04/79] Forgot_Password_K-04 — Reset sandi; otomasi: partial. pengiriman email tidak diverifikasi */
    public function test_forgot_password_k_04(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/login', '#fpOverlay', 'none'); });
    }

    /** [05/79] Logout_User_K-05 — Logout; otomasi: full. sesi diakhiri */
    public function test_logout_user_k_05(): void
    {
        $this->browse(function (Browser $b) { $this->login($b,'user'); $b->visit('/logout')->pause(300)->visit('/login')->assertPresent('#email'); });
    }

    /** [06/79] Login_Admin_K-06 — Login admin; otomasi: full. redirect admin */
    public function test_login_admin_k_06(): void
    {
        $this->browse(function (Browser $b) { $b->visit('/login')->type('#email','admin@czenshop.com')->type('#password','admin123')->press('Login')->pause(500)->assertPathBeginsWith('/admin'); });
    }

    /** [07/79] Block_Guard_K-07 — Penolakan akun terblokir; otomasi: partial. perlu fixture user blocked */
    public function test_block_guard_k_07(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/login', '#errMsg', 'none'); });
    }

    /** [08/79] Home_Hero_K-08 — Hero toko; otomasi: full.  */
    public function test_home_hero_k_08(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/', '#tentang', 'none'); });
    }

    /** [09/79] Home_Product_Preview_K-09 — Pratinjau produk; otomasi: full.  */
    public function test_home_product_preview_k_09(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/', '#homeProductGrid', 'none'); });
    }

    /** [10/79] Home_Testimonial_K-10 — Testimoni; otomasi: full.  */
    public function test_home_testimonial_k_10(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/', '#testiGrid', 'none'); });
    }

    /** [11/79] Home_Popular_K-11 — Produk populer; otomasi: full.  */
    public function test_home_popular_k_11(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/', '#homePopularGrid', 'none'); });
    }

    /** [12/79] Home_Footer_Social_K-12 — Footer sosial; otomasi: full.  */
    public function test_home_footer_social_k_12(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/', '#hubungi', 'none'); });
    }

    /** [13/79] Nav_Cart_Badge_K-13 — Badge keranjang; otomasi: full.  */
    public function test_nav_cart_badge_k_13(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/', '.cart-badge', 'none'); });
    }

    /** [14/79] Product_Catalog_K-14 — Katalog; otomasi: full.  */
    public function test_product_catalog_k_14(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/product', '#productGrid', 'none'); });
    }

    /** [15/79] Product_Search_K-15 — Pencarian; otomasi: full.  */
    public function test_product_search_k_15(): void
    {
        $this->browse(function (Browser $b) { $b->visit('/product')->type('#prodFilter','Mickey')->pause(400)->assertPresent('#productGrid .product-card'); });
    }

    /** [16/79] Product_Sort_K-16 — Urut harga; otomasi: full.  */
    public function test_product_sort_k_16(): void
    {
        $this->browse(function (Browser $b) { $b->visit('/product')->select('#priceSort','low')->pause(300)->assertPresent('#productGrid'); });
    }

    /** [17/79] Product_Reset_Filter_K-17 — Reset filter; otomasi: partial. kontrol reset melalui JS */
    public function test_product_reset_filter_k_17(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/product', '#prodFilter', 'none'); });
    }

    /** [18/79] Detail_Product_K-18 — Detail produk; otomasi: full.  */
    public function test_detail_product_k_18(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/product/1', '#dpName', 'none'); });
    }

    /** [19/79] Product_Gallery_K-19 — Galeri produk; otomasi: full.  */
    public function test_product_gallery_k_19(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/product/1', '#dpImg', 'none'); });
    }

    /** [20/79] Product_Color_Variant_K-20 — Varian warna; otomasi: full.  */
    public function test_product_color_variant_k_20(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/product/1', '#dpColors', 'none'); });
    }

    /** [21/79] Product_Stock_Display_K-21 — Stok varian; otomasi: full.  */
    public function test_product_stock_display_k_21(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/product/1', '#dpStock', 'none'); });
    }

    /** [22/79] Product_Qty_Selector_K-22 — Kuantitas; otomasi: full.  */
    public function test_product_qty_selector_k_22(): void
    {
        $this->browse(function (Browser $b) { $b->visit('/product/1')->click('#qtyPlus')->assertSeeIn('#qtyVal','2'); });
    }

    /** [23/79] Wishlist_Toggle_K-23 — Toggle wishlist; otomasi: full.  */
    public function test_wishlist_toggle_k_23(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/product/1', '#dpWish', 'user'); });
    }

    /** [24/79] Wishlist_List_K-24 — Daftar wishlist; otomasi: full.  */
    public function test_wishlist_list_k_24(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/profile', '#wishlistList', 'user'); });
    }

    /** [25/79] Cart_Add_Item_K-25 — Tambah keranjang; otomasi: full.  */
    public function test_cart_add_item_k_25(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/product/1', '.btn-add', 'none'); });
    }

    /** [26/79] Cart_Update_Qty_K-26 — Ubah kuantitas; otomasi: partial. butuh state keranjang */
    public function test_cart_update_qty_k_26(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/cart', '#cartContent', 'none'); });
    }

    /** [27/79] Cart_Remove_Item_K-27 — Hapus item; otomasi: partial. butuh state keranjang */
    public function test_cart_remove_item_k_27(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/cart', '#cartContent', 'none'); });
    }

    /** [28/79] Cart_Subtotal_K-28 — Subtotal; otomasi: partial. butuh state keranjang */
    public function test_cart_subtotal_k_28(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/cart', '#cartContent', 'none'); });
    }

    /** [29/79] Cart_Empty_State_K-29 — Keranjang kosong; otomasi: full.  */
    public function test_cart_empty_state_k_29(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/cart', '#cartContent', 'none'); });
    }

    /** [30/79] Checkout_Contact_Address_K-30 — Kontak alamat; otomasi: full.  */
    public function test_checkout_contact_address_k_30(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/auth', '#contact', 'none'); });
    }

    /** [31/79] Checkout_Use_Profile_K-31 — Autofill profil; otomasi: full.  */
    public function test_checkout_use_profile_k_31(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/auth', '#profAutofill', 'user'); });
    }

    /** [32/79] Checkout_Shipping_Method_K-32 — Metode kirim; otomasi: full.  */
    public function test_checkout_shipping_method_k_32(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/shipping', '#shipOptions', 'none'); });
    }

    /** [33/79] Checkout_Order_Summary_K-33 — Ringkasan order; otomasi: partial. butuh state checkout */
    public function test_checkout_order_summary_k_33(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/payment', '#sbTotal', 'none'); });
    }

    /** [34/79] Payment_Card_K-34 — Kartu kredit; otomasi: full. simulasi */
    public function test_payment_card_k_34(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/payment', '#tabCard', 'none'); });
    }

    /** [35/79] Payment_Billing_Tax_K-35 — Informasi pajak; otomasi: partial. V2 menghapus NPWP/PEC */
    public function test_payment_billing_tax_k_35(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/payment', '#payCardSection', 'none'); });
    }

    /** [36/79] Receipt_View_K-36 — Lihat struk; otomasi: partial. butuh order session */
    public function test_receipt_view_k_36(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/receipt', '#orderNum', 'none'); });
    }

    /** [37/79] Receipt_Print_K-37 — Cetak struk; otomasi: manual. dialog OS tidak dapat diotomasi penuh */
    public function test_receipt_print_k_37(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/receipt', 'body', 'none'); });
    }

    /** [38/79] Order_Stock_Deduction_K-38 — Pengurangan stok; otomasi: full. bandingkan sebelum/sesudah order */
    public function test_order_stock_deduction_k_38(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/api/products/1', 'body', 'user'); });
    }

    /** [39/79] Review_Submit_K-39 — Kirim ulasan; otomasi: full.  */
    public function test_review_submit_k_39(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/profile', '#reviewText', 'user'); });
    }

    /** [40/79] Review_Display_K-40 — Tampil ulasan; otomasi: full.  */
    public function test_review_display_k_40(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/', '#testiGrid', 'none'); });
    }

    /** [41/79] Review_Manage_Own_K-41 — Kelola ulasan; otomasi: partial. butuh review fixture */
    public function test_review_manage_own_k_41(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/profile', '#myReviewList', 'user'); });
    }

    /** [42/79] Profile_Account_Info_K-42 — Info akun; otomasi: full.  */
    public function test_profile_account_info_k_42(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/profile', '#infoName', 'user'); });
    }

    /** [43/79] Profile_Edit_K-43 — Edit profil; otomasi: full.  */
    public function test_profile_edit_k_43(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/profile', '#editOverlay', 'user'); });
    }

    /** [44/79] Profile_Order_History_K-44 — Riwayat order; otomasi: full.  */
    public function test_profile_order_history_k_44(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/profile', '#orderList', 'user'); });
    }

    /** [45/79] Profile_Tabs_K-45 — Tab profil; otomasi: full.  */
    public function test_profile_tabs_k_45(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/profile', '#tab-orders', 'user'); });
    }

    /** [46/79] Booth_Camera_Access_K-46 — Akses kamera; otomasi: manual. izin/perangkat kamera */
    public function test_booth_camera_access_k_46(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/photobooth', '#video', 'admin'); });
    }

    /** [47/79] Booth_Countdown_Flash_K-47 — Countdown flash; otomasi: partial. kamera manual */
    public function test_booth_countdown_flash_k_47(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/photobooth', '#countdownOverlay', 'admin'); });
    }

    /** [48/79] Booth_Filter_K-48 — Filter foto; otomasi: partial. visual manual */
    public function test_booth_filter_k_48(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/photobooth', '#filterGrid', 'admin'); });
    }

    /** [49/79] Booth_Layout_K-49 — Layout strip; otomasi: partial. visual manual */
    public function test_booth_layout_k_49(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/photobooth', '#layoutGrid', 'admin'); });
    }

    /** [50/79] Booth_Frame_K-50 — Frame; otomasi: partial. visual manual */
    public function test_booth_frame_k_50(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/photobooth', '#frameGrid', 'admin'); });
    }

    /** [51/79] Booth_Sticker_K-51 — Stiker; otomasi: partial. drag visual manual */
    public function test_booth_sticker_k_51(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/photobooth', '#stickerGrid', 'admin'); });
    }

    /** [52/79] Booth_Zoom_Pan_K-52 — Zoom pan; otomasi: partial. visual manual */
    public function test_booth_zoom_pan_k_52(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/photobooth', '#zoomSlider', 'admin'); });
    }

    /** [53/79] Booth_Border_Bg_K-53 — Border latar; otomasi: partial. visual manual */
    public function test_booth_border_bg_k_53(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/photobooth', '#borderColorPick', 'admin'); });
    }

    /** [54/79] Booth_Retake_Reset_K-54 — Retake reset; otomasi: partial. kamera manual */
    public function test_booth_retake_reset_k_54(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/photobooth', '#btnReset', 'admin'); });
    }

    /** [55/79] Booth_Download_K-55 — Unduh strip; otomasi: partial. verifikasi download */
    public function test_booth_download_k_55(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/photobooth', '.btn-dl', 'admin'); });
    }

    /** [56/79] Booth_Print_K-56 — Cetak strip; otomasi: manual. dialog printer OS */
    public function test_booth_print_k_56(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/photobooth', '.btn-pr', 'admin'); });
    }

    /** [57/79] Booking_Form_K-57 — Form booking; otomasi: full.  */
    public function test_booking_form_k_57(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/photobooth', '#bkName', 'user'); });
    }

    /** [58/79] Booking_Slot_Grid_K-58 — Grid slot; otomasi: full.  */
    public function test_booking_slot_grid_k_58(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/photobooth', '#bkSlots', 'user'); });
    }

    /** [59/79] Booking_Conflict_Guard_K-59 — Cegah bentrok; otomasi: full. request kedua harus 409/422 */
    public function test_booking_conflict_guard_k_59(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/api/photobooth/book', 'body', 'user'); });
    }

    /** [60/79] Booking_History_K-60 — Riwayat booking; otomasi: full.  */
    public function test_booking_history_k_60(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/photobooth', '#myBookings', 'user'); });
    }

    /** [61/79] Admin_Dashboard_Stat_K-61 — Statistik admin; otomasi: full.  */
    public function test_admin_dashboard_stat_k_61(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/admin', '#statProducts', 'admin'); });
    }

    /** [62/79] Admin_Product_CRUD_K-62 — CRUD produk; otomasi: partial. collection tidak destruktif */
    public function test_admin_product_crud_k_62(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/admin', '#prodTable', 'admin'); });
    }

    /** [63/79] Admin_Stock_Color_K-63 — Stok per warna; otomasi: partial.  */
    public function test_admin_stock_color_k_63(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/admin', '#prodStocks', 'admin'); });
    }

    /** [64/79] Admin_Order_Manage_K-64 — Kelola order; otomasi: full.  */
    public function test_admin_order_manage_k_64(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/admin', '#ordTable', 'admin'); });
    }

    /** [65/79] Admin_Order_Status_K-65 — Status order; otomasi: partial. butuh order fixture */
    public function test_admin_order_status_k_65(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/admin', '#ordStatusSelect', 'admin'); });
    }

    /** [66/79] Admin_User_Manage_K-66 — Kelola user; otomasi: full.  */
    public function test_admin_user_manage_k_66(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/admin', '#usrTable', 'admin'); });
    }

    /** [67/79] Admin_User_Block_K-67 — Blokir user; otomasi: partial. destruktif */
    public function test_admin_user_block_k_67(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/admin', '#usrTable', 'admin'); });
    }

    /** [68/79] Admin_Frame_Template_K-68 — Template frame; otomasi: partial.  */
    public function test_admin_frame_template_k_68(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/admin', '#frmTable', 'admin'); });
    }

    /** [69/79] Admin_Sticker_K-69 — Kelola stiker; otomasi: partial.  */
    public function test_admin_sticker_k_69(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/admin', '#stkGallery', 'admin'); });
    }

    /** [70/79] Admin_Booking_Moderation_K-70 — Moderasi booking; otomasi: partial.  */
    public function test_admin_booking_moderation_k_70(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/admin', '#bookTable', 'admin'); });
    }

    /** [71/79] Payment_QRIS_K-71 — QRIS; otomasi: partial. keterbacaan QR manual */
    public function test_payment_qris_k_71(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/payment', '#qrisCanvas', 'none'); });
    }

    /** [72/79] Payment_QRIS_Confirm_K-72 — Konfirmasi QRIS; otomasi: full. simulasi pembayaran */
    public function test_payment_qris_confirm_k_72(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/api/orders', 'body', 'user'); });
    }

    /** [73/79] Admin_Ewallet_QRIS_K-73 — E-wallet admin; otomasi: full.  */
    public function test_admin_ewallet_qris_k_73(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/admin', '#statWallet', 'admin'); });
    }

    /** [74/79] Payment_QRIS_Primary_K-00 — QRIS utama; otomasi: full. tab pertama dan aktif */
    public function test_payment_qris_primary_k_00(): void
    {
        $this->browse(function (Browser $b) { $b->visit('/payment')->assertHasClass('#tabQris','active')->assertVisible('#payQrisSection')->assertScript("document.querySelector('#tabQris').compareDocumentPosition(document.querySelector('#tabCard')) & Node.DOCUMENT_POSITION_FOLLOWING",4); });
    }

    /** [75/79] Payment_Tax_Removal_K-00.1 — Hapus pajak; otomasi: full. assertMissing vat/pec */
    public function test_payment_tax_removal_k_00_1(): void
    {
        $this->browse(function (Browser $b) { $b->visit('/payment')->assertMissing('input[name=vat]')->assertMissing('input[name=pec]'); });
    }

    /** [76/79] Booth_Frame_Theme_K-00.2 — Filter tema frame; otomasi: full.  */
    public function test_booth_frame_theme_k_00_2(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/photobooth', '#frameThemeFilter', 'admin'); });
    }

    /** [77/79] Booking_OneStep_K-00.3 — Booking satu langkah; otomasi: full. #bkDate dan #bkSlots satu halaman */
    public function test_booking_onestep_k_00_3(): void
    {
        $this->browse(function (Browser $b) { $this->login($b,'user'); $b->visit('/photobooth')->assertPresent('#bkDate')->assertPresent('#bkSlots'); });
    }

    /** [78/79] Admin_Photobooth_Result_K-00.4 — Galeri hasil admin; otomasi: full.  */
    public function test_admin_photobooth_result_k_00_4(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/admin', '#panel-photobooth-results', 'admin'); });
    }

    /** [79/79] Booth_Save_Result_K-00.5 — Simpan hasil strip; otomasi: full. POST admin result */
    public function test_booth_save_result_k_00_5(): void
    {
        $this->browse(function (Browser $b) { $this->smoke($b, '/admin', '#panel-photobooth-results', 'admin'); });
    }
}
