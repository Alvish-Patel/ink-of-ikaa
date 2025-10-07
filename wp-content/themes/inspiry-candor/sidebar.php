<?php if ( is_active_sidebar( 'default-sidebar' ) ) : ?>
    <div class="col-md-4">
        <aside class="sidebar">
			<?php dynamic_sidebar( 'default-sidebar' ); ?>
        </aside><!-- .sidebar -->
    </div><!-- .col-md-4 -->
<?php endif; ?>