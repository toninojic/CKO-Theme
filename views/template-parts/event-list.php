<?php
/**
 * Spisak događaja.
 *
 * @package CkoTheme
 *
 * @var array $args events: WP_Post[].
 */
?>
<ul class="event-list">
	<?php foreach ( $args['events'] as $item ) : ?>
		<?php
		$e = cko_get_event( $item->ID );
		$d = array_map( 'intval', explode( '-', $e['date'] ) );
		?>
		<li class="event-row<?php echo $e['is_over'] ? ' is-over' : ''; ?>">
			<time class="event-date" datetime="<?php echo esc_attr( $e['date'] ); ?>"><b><?php echo esc_html( isset( $d[2] ) ? $d[2] : '' ); ?></b> <span><?php echo esc_html( isset( $d[1] ) && $d[1] ? cko_month_name( $d[1] ) : '' ); ?></span></time>
			<div class="event-info">
				<h3><a href="<?php echo esc_url( get_permalink( $item ) ); ?>"><?php echo esc_html( get_the_title( $item ) ); ?></a></h3>
				<p><?php echo esc_html( $e['when'] . ( $e['location'] ? ', ' . $e['location'] : '' ) ); ?></p>
			</div>
			<?php if ( $e['link'] && ! $e['is_over'] ) : ?><a class="button" href="<?php echo esc_url( $e['link'] ); ?>"><?php echo esc_html( cko_t( 'sign_up' ) ); ?></a><?php endif; ?>
		</li>
	<?php endforeach; ?>
</ul>
