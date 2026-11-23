<?php

use Illuminate\Support\Facades\Schedule;

## Quét lead mới chưa được liên hệ khi hết hạn SLA 24h để thông báo
Schedule::command(\App\Console\Commands\Lead\ScanLeadSlaOverdueCommand::class)->everyTenMinutes();

## Lịch xuất bản gộp: auto-đăng mọi record nguồn (article/newsletter/campaign/platform_update) khi tới ngày
## trong editorial_calendar. Thay cho article:publish-scheduled + newsletter:send-scheduled.
Schedule::command(\App\Console\Commands\EditorialCalendar\PublishScheduledEditorialCalendarCommand::class)->everyMinute();

## Quét chiến dịch đang chạy còn dưới 3 ngày để thông báo sắp hết hạn
Schedule::command(\App\Console\Commands\Campaign\ScanExpiringCampaignCommand::class)->dailyAt('08:00');

## Watchdog: khởi động lại chuỗi gửi email bị kẹt (status=sending, worker crash / job unserialize lỗi)
Schedule::command(\App\Console\Commands\Newsletter\ResumeStuckNewsletterCommand::class)->everyFiveMinutes();
