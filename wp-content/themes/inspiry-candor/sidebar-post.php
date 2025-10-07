<?php if ( is_active_sidebar( 'post-sidebar' ) ) : ?>
    <div class="col-md-4">
        <aside class="sidebar">
			<?php dynamic_sidebar( 'post-sidebar' ); ?>
        </aside><!-- .sidebar -->
    </div><!-- .col-md-4 -->
<?php endif; ?>