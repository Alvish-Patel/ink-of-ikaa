<?php if ( is_active_sidebar( 'page-sidebar' ) ) : ?>
    <div class="col-md-4">
        <aside class="sidebar">
			<?php dynamic_sidebar( 'page-sidebar' ); ?>
        </aside><!-- .sidebar -->
    </div><!-- .col-md-4 -->
<?php endif; ?>