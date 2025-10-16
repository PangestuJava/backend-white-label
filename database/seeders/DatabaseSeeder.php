<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\Data\FeeSeeder;
use Database\Seeders\Data\RoleSeeder;
use Database\Seeders\Data\TourSeeder;
use Database\Seeders\Data\UnitSeeder;
use Database\Seeders\Data\AdminSeeder;
use Database\Seeders\Data\BrandSeeder;
use Database\Seeders\Data\EventSeeder;
use Database\Seeders\Data\BannerSeeder;
use Database\Seeders\Data\ClassesSeeder;
use Database\Seeders\Data\CompanySeeder;
use Database\Seeders\Data\CountrySeeder;
use Database\Seeders\Data\SessionSeeder;
use Database\Seeders\Data\TourTypeSeeder;
use Database\Seeders\Data\ProfessionSeeder;
use Database\Seeders\Data\TicketTourSeeder;
use Database\Seeders\Data\TourVoucherSeeder;
use Database\Seeders\Data\BusinessTypeSeeder;
use Database\Seeders\Data\EventVoucherSeeder;
use Database\Seeders\Data\ChannelSettingSeeder;
use Database\Seeders\Data\TopicReferenceSeeder;
use Database\Seeders\Data\CityDestinationSeeder;
use Database\Seeders\Data\ProductCategorySeeder;
use Database\Seeders\Data\UserHasReferenceSeeder;
use Database\Seeders\Data\TourVoucherTicketSeeder;
use Database\Seeders\Permission\PermissionRoleSeeder;
use Database\Seeders\Permission\PermissionTourSeeder;
use Database\Seeders\Permission\PermissionUnitSeeder;
use Database\Seeders\Permission\PermissionUserSeeder;
use Database\Seeders\Permission\PermissionAdminSeeder;
use Database\Seeders\Permission\PermissionBrandSeeder;
use Database\Seeders\Permission\PermissionEventSeeder;
use Database\Seeders\Permission\PermissionBannerSeeder;
use Database\Seeders\Permission\PermissionIncomeSeeder;
use Database\Seeders\Permission\PermissionQrCodeSeeder;
use Database\Seeders\Permission\PermissionRatingSeeder;
use Database\Seeders\Permission\PermissionClassesSeeder;
use Database\Seeders\Permission\PermissionCompanySeeder;
use Database\Seeders\Permission\PermissionCountrySeeder;
use Database\Seeders\Permission\PermissionProductSeeder;
use Database\Seeders\Permission\PermissionProfileSeeder;
use Database\Seeders\Permission\PermissionSessionSeeder;
use Database\Seeders\Permission\PermissionAnalyticSeeder;
use Database\Seeders\Permission\PermissionFeeEventSeeder;
use Database\Seeders\Permission\PermissionTourTypeSeeder;
use Database\Seeders\Permission\PermissionWithdrawSeeder;
use Database\Seeders\Permission\PermissionBuyTicketSeeder;
use Database\Seeders\Permission\PermissionProfessionSeeder;
use Database\Seeders\Permission\PermissionTicketTourSeeder;
use Database\Seeders\Permission\PermissionActivityLogSeeder;
use Database\Seeders\Permission\PermissionCompanyTourSeeder;
use Database\Seeders\Permission\PermissionParticipantSeeder;
use Database\Seeders\Permission\PermissionSocialMediaSeeder;
use Database\Seeders\Permission\PermissionTourVoucherSeeder;
use Database\Seeders\Permission\PermissionBusinessTypeSeeder;
use Database\Seeders\Permission\PermissionCompanyEventSeeder;
use Database\Seeders\Permission\PermissionDashboardTotalInfo;
use Database\Seeders\Permission\PermissionEventVoucherSeeder;
use Database\Seeders\Permission\PermissionOrderHistorySeeder;
use Database\Seeders\Permission\PermissionReportRatingSeeder;
use Database\Seeders\Permission\PermissionChannelSettingSeeder;
use Database\Seeders\Permission\PermissionPaymentChannelSeeder;
use Database\Seeders\Permission\PermissionTopicReferenceSeeder;
use Database\Seeders\Permission\PermissionCityDestinationSeeder;
use Database\Seeders\Permission\PermissionCompanyDashboardSeeder;
use Database\Seeders\Permission\PermissionLimitTransactionSeeder;
use Database\Seeders\Permission\PermissionTicketTourSpecialSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Data Seeders
        $this->call([
            RoleSeeder::class,
            ProfessionSeeder::class,
            AdminSeeder::class,
            BusinessTypeSeeder::class,
            CompanySeeder::class,
            BrandSeeder::class,
            UnitSeeder::class,
            TopicReferenceSeeder::class,
            UserHasReferenceSeeder::class,
            CityDestinationSeeder::class,
            EventSeeder::class,
            ClassesSeeder::class,
            SessionSeeder::class,
            BannerSeeder::class,
            EventVoucherSeeder::class,
            TourTypeSeeder::class,
            TourSeeder::class,
            TicketTourSeeder::class,
            TourVoucherSeeder::class,
            TourVoucherTicketSeeder::class,
            FeeSeeder::class,
            ProductCategorySeeder::class,
            ChannelSettingSeeder::class,
            CountrySeeder::class,
        ]);

        // Permission Seeders
        $this->call([
            PermissionProfessionSeeder::class,
            PermissionTopicReferenceSeeder::class,
            PermissionBusinessTypeSeeder::class,
            PermissionCompanySeeder::class,
            PermissionUnitSeeder::class,
            PermissionBannerSeeder::class,
            PermissionSocialMediaSeeder::class,
            PermissionCityDestinationSeeder::class,
            PermissionEventSeeder::class,
            PermissionClassesSeeder::class,
            PermissionAdminSeeder::class,
            PermissionEventVoucherSeeder::class,
            PermissionProfileSeeder::class,
            PermissionRoleSeeder::class,
            PermissionDashboardTotalInfo::class,
            PermissionOrderHistorySeeder::class,
            PermissionQrCodeSeeder::class,
            PermissionParticipantSeeder::class,
            PermissionBuyTicketSeeder::class,
            PermissionIncomeSeeder::class,
            PermissionBrandSeeder::class,
            PermissionSessionSeeder::class,
            PermissionTourTypeSeeder::class,
            PermissionTourSeeder::class,
            PermissionTicketTourSeeder::class,
            PermissionActivityLogSeeder::class,
            PermissionTourVoucherSeeder::class,
            PermissionFeeEventSeeder::class,
            PermissionCompanyEventSeeder::class,
            PermissionWithdrawSeeder::class,
            PermissionCompanyTourSeeder::class,
            PermissionProductSeeder::class,
            PermissionCompanyDashboardSeeder::class,
            PermissionChannelSettingSeeder::class,
            PermissionAnalyticSeeder::class,
            PermissionLimitTransactionSeeder::class,
            PermissionRatingSeeder::class,
            PermissionReportRatingSeeder::class,
            PermissionTicketTourSpecialSeeder::class,
            PermissionPaymentChannelSeeder::class,
            PermissionUserSeeder::class,
            PermissionCountrySeeder::class,
        ]);
    }
}
