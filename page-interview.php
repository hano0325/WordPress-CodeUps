<?php
/* Template Name: 面談リンク */
get_header();

$interview_url         = SCF::get('interview_url');
$interview_title       = SCF::get('interview_title');
$interview_date        = SCF::get('interview_date');
$interview_time        = SCF::get('interview_time');
$interview_duration    = SCF::get('interview_duration') ?: '60';
$interview_email       = SCF::get('interview_email');
$interview_description = SCF::get('interview_description');
?>
<div id="mv" class="mv-lower mv-lower--mask">
    <div class="mv-lower__inner">
        <div class="mv-lower__title">
            <h1 class="mv-lower__title-main">Interview</h1>
        </div>
        <div class="mv-lower__img">
            <picture>
                <source srcset="<?php echo get_template_directory_uri() ?>/assets/images/common/contact-pc.jpg"
                    media="(min-width: 768px)" />
                <img src="<?php echo get_template_directory_uri() ?>/assets/images/common/contact-sp.jpg"
                    alt="海と砂が広がっている写真" />
            </picture>
        </div>
    </div>
</div>
<?php get_template_part('breadcrumb'); ?>
<main>
    <div class="interview interview-layout">
        <div class="interview__inner inner">
            <div class="title">
                <p class="title__main">Interview</p>
                <h2 class="title__sub">面談リンク</h2>
            </div>
            <?php if (!empty($interview_url)) : ?>
                <?php
                // Gmail mailto リンク生成
                $mail_subject = $interview_title;
                $mail_body    = "面談のご案内\n\n"
                    . "タイトル: " . $interview_title . "\n"
                    . "日時: " . $interview_date . " " . $interview_time . "\n"
                    . "面談リンク: " . $interview_url . "\n";
                if (!empty($interview_description)) {
                    $mail_body .= "\n" . $interview_description . "\n";
                }
                $mailto_url = 'mailto:' . rawurlencode($interview_email)
                    . '?subject=' . rawurlencode($mail_subject)
                    . '&body=' . rawurlencode($mail_body);

                // Google カレンダー リンク生成
                $calendar_url = '';
                if (!empty($interview_date) && !empty($interview_time)) {
                    $start_dt  = new DateTime($interview_date . ' ' . $interview_time);
                    $end_dt    = clone $start_dt;
                    $end_dt->modify('+' . intval($interview_duration) . ' minutes');
                    $cal_start = $start_dt->format('Ymd\THis');
                    $cal_end   = $end_dt->format('Ymd\THis');
                    $cal_details = "面談リンク: " . $interview_url;
                    if (!empty($interview_description)) {
                        $cal_details .= "\n" . $interview_description;
                    }
                    $calendar_url = 'https://calendar.google.com/calendar/render'
                        . '?action=TEMPLATE'
                        . '&text=' . rawurlencode($interview_title)
                        . '&dates=' . $cal_start . '/' . $cal_end
                        . '&details=' . rawurlencode($cal_details)
                        . '&location=' . rawurlencode('オンライン');
                }
                ?>
                <div class="interview__card">
                    <dl class="interview__details">
                        <div class="interview__details-item">
                            <dt class="interview__label">面談タイトル</dt>
                            <dd class="interview__value"><?php echo esc_html($interview_title); ?></dd>
                        </div>
                        <?php if (!empty($interview_date)) : ?>
                            <div class="interview__details-item">
                                <dt class="interview__label">日時</dt>
                                <dd class="interview__value">
                                    <?php echo esc_html($interview_date); ?>
                                    <?php if (!empty($interview_time)) : ?>
                                        <?php echo esc_html($interview_time); ?>
                                    <?php endif; ?>
                                    （<?php echo esc_html($interview_duration); ?>分）
                                </dd>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($interview_description)) : ?>
                            <div class="interview__details-item">
                                <dt class="interview__label">詳細</dt>
                                <dd class="interview__value"><?php echo nl2br(esc_html($interview_description)); ?></dd>
                            </div>
                        <?php endif; ?>
                    </dl>
                    <div class="interview__meeting">
                        <a href="<?php echo esc_url($interview_url); ?>" class="interview__meeting-link" target="_blank" rel="noopener noreferrer">
                            面談に参加する
                        </a>
                    </div>
                    <div class="interview__actions">
                        <a href="<?php echo esc_attr($mailto_url); ?>" class="interview__button interview__button--gmail">
                            Gmailで連絡
                        </a>
                        <?php if (!empty($calendar_url)) : ?>
                            <a href="<?php echo esc_url($calendar_url); ?>" class="interview__button interview__button--calendar" target="_blank" rel="noopener noreferrer">
                                Googleカレンダーに追加
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php else : ?>
                <p class="interview__empty">現在、面談リンクは設定されていません。</p>
            <?php endif; ?>
        </div>
    </div>
<?php get_footer(); ?>
