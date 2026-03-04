<?php
/**
 * Template Name: Garment Care
 * 
 * This template displays the luxury 3D garment care guide based on the image reference.
 */

get_header(); ?>

<style>
/* 
    Garment Care 3D / Neumorphic Styles 
*/
.gc-3d-page {
    background-color: #faf8f5; /* Neumorphic base color */
    color: #4a443d;
    font-family: var(--font-body), sans-serif;
    min-height: 100vh;
    padding-bottom: 100px;
    overflow-x: hidden;
}

/* Texture Overlay for the top header */
.gc-3d-top-texture {
    width: 100%;
    height: 350px;
    background: var(--gc-hero-bg-mobile, radial-gradient(circle at top, rgba(0,0,0,0.02) 0%, transparent 70%));
    background-size: cover;
    background-position: center;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
}

.gc-3d-top-texture::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(255,255,255,0.5) 0%, transparent 40%, rgba(0,0,0,0.01) 60%, transparent 100%);
    pointer-events: none;
}

.gc-3d-top-text {
    font-family: var(--font-heading), serif;
    font-size: 1.3rem;
    color: #4a443d;
    letter-spacing: 0.03em;
    position: relative;
    z-index: 2;
}

/* Divider Section */
.gc-3d-divider-wrapper {
    text-align: center;
    padding: 20px 0 40px;
}

.gc-3d-divider {
    display: flex;
    align-items: center;
    justify-content: center;
    max-width: 400px;
    margin: 0 auto 30px;
    gap: 10px;
}

.gc-3d-divider-line {
    flex: 1;
    height: 1px;
    background-color: #d1ba95; /* Gold-ish brown */
    opacity: 0.5;
}

.gc-3d-divider-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    border: 1px solid #d1ba95;
    background-color: transparent;
}

.gc-3d-subtitle {
    font-family: var(--font-heading), serif;
    font-size: 1.35rem;
    color: #3b3631;
    letter-spacing: 0.02em;
}

/* Grid Section */
.gc-3d-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 30px;
    max-width: 900px;
    margin: 0 auto 80px;
    padding: 0 20px;
}

@media (max-width: 768px) {
    .gc-3d-grid {
        grid-template-columns: 1fr;
        gap: 25px;
    }
}

/* The Neumorphic Card */
.gc-3d-card {
    background-color: #faf8f5; /* Exact match to page bg */
    border-radius: 20px;
    padding: 50px 40px;
    text-align: center;
    /* Soft 3D shadow lift */
    box-shadow: 
        -10px -10px 20px rgba(255, 255, 255, 0.8),
        10px 10px 25px rgba(212, 203, 191, 0.4);
    transition: transform 0.4s ease, box-shadow 0.4s ease;
}

.gc-3d-card:hover {
    transform: translateY(-3px);
    box-shadow: 
        -15px -15px 30px rgba(255, 255, 255, 0.9),
        15px 15px 30px rgba(212, 203, 191, 0.5);
}

.gc-3d-icon {
    display: flex;
    justify-content: center;
    margin-bottom: 20px;
    color: #a48252; /* Deep Gold */
}

.gc-3d-card-title {
    font-family: var(--font-heading), serif;
    font-size: 1.7rem;
    color: #3b3631;
    margin-bottom: 20px;
    font-weight: 400;
}

.gc-3d-card-text {
    font-size: 0.95rem;
    line-height: 1.8;
    color: #5c554e;
    margin: 0;
}

/* Footer / Delicate pieces */
.gc-3d-footer {
    text-align: center;
    max-width: 700px;
    margin: 0 auto;
    padding: 60px 20px 40px;
    /* Soft top gradient to separate section */
    background: radial-gradient(ellipse at top, rgba(212, 203, 191, 0.15) 0%, transparent 60%);
}

.gc-3d-footer-title {
    font-family: var(--font-heading), serif;
    font-size: 2rem;
    color: #3b3631;
    margin-bottom: 20px;
    font-weight: 400;
}

.gc-3d-footer-text {
    font-size: 1.05rem;
    line-height: 1.8;
    color: #5c554e;
    margin-bottom: 40px;
}

.gc-3d-badge {
    display: inline-block;
    padding: 14px 34px;
    border-radius: 50px;
    border: 1px solid rgba(164, 130, 82, 0.3);
    /* Inset shadow for pill depth */
    box-shadow: 
        inset 4px 4px 8px rgba(212, 203, 191, 0.3),
        inset -4px -4px 8px rgba(255, 255, 255, 0.7);
    background-color: #f8f6f2;
}

.gc-3d-badge-text {
    font-size: 0.9rem;
    color: #8a6c42;
    letter-spacing: 0.05em;
}

/* Care Guide Image Section */
.gc-care-image-section {
    text-align: center;
    padding: 10px 20px 50px;
}

.gc-care-image-frame {
    display: inline-block;
    position: relative;
    border-radius: 24px;
    padding: 18px;
    background: #faf8f5;
    box-shadow:
        -12px -12px 24px rgba(255, 255, 255, 0.85),
        14px 14px 30px rgba(200, 188, 172, 0.45),
        0 0 0 1px rgba(164, 130, 82, 0.15);
    transition: transform 0.5s ease, box-shadow 0.5s ease;
    max-width: 480px;
    margin: 0 auto;
}

.gc-care-image-frame:hover {
    transform: translateY(-6px);
    box-shadow:
        -16px -16px 32px rgba(255, 255, 255, 0.95),
        18px 18px 36px rgba(200, 188, 172, 0.55),
        0 0 0 1px rgba(164, 130, 82, 0.2);
}

.gc-care-image-frame::before {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: 24px;
    border: 1.5px solid rgba(164, 130, 82, 0.2);
    pointer-events: none;
}

.gc-care-image-frame img {
    display: block;
    width: 100%;
    max-width: 440px;
    border-radius: 14px;
    object-fit: contain;
}

.gc-care-image-caption {
    display: block;
    margin-top: 20px;
    font-family: var(--font-heading), serif;
    font-style: italic;
    font-size: 1rem;
    color: #a48252;
    letter-spacing: 0.04em;
    opacity: 0.85;
}

/* Animations */
.gc-fade-in {
    opacity: 0;
    transform: translateY(20px);
    transition: opacity 1s ease, transform 1s ease;
}
.gc-fade-in.is-visible {
    opacity: 1;
    transform: translateY(0);
}
.gc-delay-1 { transition-delay: 0.1s; }
.gc-delay-2 { transition-delay: 0.2s; }
</style>

<div class="gc-3d-page">
    
    <!-- Top Hero -->
    <?php
$gc_mobile_img = get_theme_mod('isemoody_garment_hero_image_mobile', '');
$gc_mobile_style = $gc_mobile_img ? ' style="--gc-hero-bg-mobile: url(' . esc_url($gc_mobile_img) . ');"' : '';
?>
    <div class="gc-3d-top-texture gc-fade-in"<?php echo $gc_mobile_style; ?>>
        <div style="text-align:center; position:relative; z-index:2;">
            <p class="gc-3d-top-text" style="font-size:1.6rem; margin-bottom:10px;"><?php esc_html_e('Handle With Love. Handmade Art.', 'isemoody'); ?></p>
            <p style="font-size:0.97rem; color:#6b6258; max-width:560px; margin:0 auto; line-height:1.75;"><?php esc_html_e('Your IseMoody dress is not just a garment; it is a piece of handmade art.', 'isemoody'); ?></p>
        </div>
    </div>

    <!-- Intro -->
    <div class="gc-3d-divider-wrapper gc-fade-in">
        <div class="gc-3d-divider">
            <span class="gc-3d-divider-line"></span>
            <span class="gc-3d-divider-dot"></span>
            <span class="gc-3d-divider-line"></span>
        </div>
        <p class="gc-3d-subtitle" style="max-width:620px; margin:0 auto 12px; font-size:1.05rem; font-weight:400; color:#5c554e; line-height:1.8;">
            <?php esc_html_e('Each print is applied by hand, using slow and intricate techniques. Every piece is unique, just like the woman who wears it.', 'isemoody'); ?>
        </p>
        <p style="font-family:var(--font-body),sans-serif; font-size:0.95rem; color:#7a7060; max-width:520px; margin:8px auto 0; line-height:1.75;">
            <?php esc_html_e('Caring for your dress gently ensures it can live with you for a long time.', 'isemoody'); ?>
        </p>
    </div>

    <!-- Care Guide Visual -->
    <div class="gc-care-image-section gc-fade-in">
        <div class="gc-care-image-frame">
            <img
                src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/garment-care-guide.jpg"
                alt="<?php esc_attr_e('IseMoody Garment Care Guide', 'isemoody'); ?>"
                loading="lazy"
            >
        </div>
        <span class="gc-care-image-caption"><?php esc_html_e('Handle with love. Wear with pride.', 'isemoody'); ?></span>
    </div>

    <!-- 4 Care Cards Grid -->
    <div class="gc-3d-grid container">
        
        <!-- Fabric & Materials -->
        <div class="gc-3d-card gc-fade-in">
            <div class="gc-3d-icon">
                <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2L2 7l10 5 10-5-10-5z"/>
                    <path d="M2 17l10 5 10-5"/>
                    <path d="M2 12l10 5 10-5"/>
                </svg>
            </div>
            <h3 class="gc-3d-card-title"><?php esc_html_e('Fabric & Materials', 'isemoody'); ?></h3>
            <p class="gc-3d-card-text">
                <strong><?php esc_html_e('Fabric:', 'isemoody'); ?></strong> <?php esc_html_e('100% cotton', 'isemoody'); ?><br>
                <strong><?php esc_html_e('Trim:', 'isemoody'); ?></strong> <?php esc_html_e('100% silk', 'isemoody'); ?><br><br>
                <?php esc_html_e('Natural fibres were chosen for their breathability, softness, and ability to age beautifully over time.', 'isemoody'); ?>
            </p>
        </div>

        <!-- Washing With Care -->
        <div class="gc-3d-card gc-fade-in gc-delay-1">
            <div class="gc-3d-icon">
                <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    <path d="M12 8v4"/>
                    <path d="M12 16h.01"/>
                </svg>
            </div>
            <h3 class="gc-3d-card-title"><?php esc_html_e('Washing With Care', 'isemoody'); ?></h3>
            <p class="gc-3d-card-text">
                <?php esc_html_e('Hand wash only', 'isemoody'); ?><br>
                <?php esc_html_e('Wash separately from other clothes', 'isemoody'); ?><br>
                <?php esc_html_e('Use cold water', 'isemoody'); ?><br><br>
                <em><?php esc_html_e('For the first 3 washes, colours may run slightly. This is not a flaw — it\'s part of the magic of handmade prints.', 'isemoody'); ?></em>
            </p>
        </div>

        <!-- What to Avoid -->
        <div class="gc-3d-card gc-fade-in">
            <div class="gc-3d-icon">
                <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/>
                </svg>
            </div>
            <h3 class="gc-3d-card-title"><?php esc_html_e('What to Avoid', 'isemoody'); ?></h3>
            <p class="gc-3d-card-text">
                <?php esc_html_e('Bleach', 'isemoody'); ?><br>
                <?php esc_html_e('Wringing', 'isemoody'); ?><br>
                <?php esc_html_e('Soaking', 'isemoody'); ?><br>
                <?php esc_html_e('Washing Machine', 'isemoody'); ?><br>
                <?php esc_html_e('Tumble drying', 'isemoody'); ?><br><br>
                <em><?php esc_html_e('These actions can damage both the fabric and the hand-applied print.', 'isemoody'); ?></em>
            </p>
        </div>

        <!-- Drying -->
        <div class="gc-3d-card gc-fade-in gc-delay-1">
            <div class="gc-3d-icon">
                <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                    <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                </svg>
            </div>
            <h3 class="gc-3d-card-title"><?php esc_html_e('Drying', 'isemoody'); ?></h3>
            <p class="gc-3d-card-text">
                <?php esc_html_e('Air dry naturally', 'isemoody'); ?><br>
                <?php esc_html_e('Keep away from direct sunlight', 'isemoody'); ?><br>
                <?php esc_html_e('Gently reshape while damp', 'isemoody'); ?>
            </p>
        </div>

    </div>

    <!-- Footer / Closing -->
    <div class="gc-3d-footer container gc-fade-in">
        <h2 class="gc-3d-footer-title"><?php esc_html_e('Wear With Pride.', 'isemoody'); ?></h2>
        <p class="gc-3d-footer-text">
            <?php esc_html_e('You are carrying a story, not just a dress. Handmade prints evolve with time. They soften, deepen, and become part of your life.', 'isemoody'); ?>
        </p>
        <div class="gc-3d-badge">
            <span class="gc-3d-badge-text"><?php esc_html_e('Wear it. Love it. Let it live with you.', 'isemoody'); ?></span>
        </div>
    </div>

</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add("is-visible");
                obs.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.gc-fade-in').forEach((el) => {
        observer.observe(el);
    });
});
</script>

<?php get_footer(); ?>
