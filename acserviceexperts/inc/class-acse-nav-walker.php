<?php
/**
 * Primary navigation walker.
 * Top-level items with children render a <button> (keyboard/touch accessible) that toggles the sub-menu.
 *
 * @package ACSE
 */

defined( 'ABSPATH' ) || exit;

class ACSE_Nav_Walker extends Walker_Nav_Menu {

	/** @var int Counter for unique sub-menu ids. */
	private $sub_index = 0;

	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$output .= sprintf( '<ul class="nav__sub" id="sub-menu-%d">', $this->sub_index );
	}

	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '</ul>';
	}

	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$has_children = in_array( 'menu-item-has-children', (array) $item->classes, true );
		$is_current   = in_array( 'current-menu-item', (array) $item->classes, true );
		$title        = apply_filters( 'the_title', $item->title, $item->ID );

		if ( 0 === $depth ) {
			$li_class = 'nav__item' . ( $has_children ? ' nav__item--has-sub' : '' );
			$output  .= sprintf( '<li class="%s"%s>', esc_attr( $li_class ), $has_children ? ' data-dropdown' : '' );

			if ( $has_children ) {
				++$this->sub_index;
				$output .= sprintf(
					'<button class="nav__link" type="button" aria-expanded="false" aria-controls="sub-menu-%1$d">%2$s %3$s</button>',
					$this->sub_index,
					esc_html( $title ),
					acse_icon( 'chevron' )
				);
				return;
			}

			$output .= sprintf(
				'<a class="nav__link" href="%1$s"%2$s>%3$s</a>',
				esc_url( $item->url ),
				$is_current ? ' aria-current="page"' : '',
				esc_html( $title )
			);
			return;
		}

		$output .= sprintf(
			'<li><a href="%1$s"%2$s>%3$s</a>',
			esc_url( $item->url ),
			$is_current ? ' aria-current="page"' : '',
			esc_html( $title )
		);
	}

	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		$output .= '</li>';
	}
}
