<?php
/**
 * The template for pages that cannot be found.
 */

get_header();
?>

<main id="main-content">
    <section class="py-20 bg-[var(--off-white)] min-h-[60vh] flex items-center">
        <div class="container mx-auto px-4 text-center">
            <p class="text-[var(--brand-red)] font-semibold uppercase mb-4">Error 404</p>
            <h1 class="title-mark inline-block mb-8">Page not found</h1>

            <p class="text-lg max-w-2xl mx-auto mb-8">
                Sorry, the page you are looking for may have been moved, renamed or no longer exists.
            </p>

            <div class="flex flex-col items-center justify-center gap-4 sm:flex-row">
                <a class="bg-[var(--brand-red)] text-white font-semibold rounded-[4px] px-8 py-3 transition-opacity duration-200 hover:opacity-85" href="<?php echo esc_url(home_url('/')); ?>">
                    Back to homepage
                </a>

                <a class="font-semibold pb-1 border-b border-[var(--brand-red)]" href="<?php echo esc_url(home_url('/news-events/')); ?>">
                    View news &amp; events
                </a>
            </div>
        </div>
    </section>
</main>

<?php
get_footer();
