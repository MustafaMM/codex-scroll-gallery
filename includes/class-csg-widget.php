<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Widget_Base;

class Codex_Scroll_Gallery_Widget extends Widget_Base {

	public function get_name() {
		return 'csg-scroll-gallery';
	}

	public function get_title() {
		return esc_html__( 'Scroll Expanding Gallery', 'codex-scroll-gallery' );
	}

	public function get_icon() {
		return 'eicon-gallery-grid';
	}

	public function get_categories() {
		return array( 'basic' );
	}

	public function get_keywords() {
		return array( 'gallery', 'scroll', 'image', 'fullscreen', 'gsap', 'story' );
	}

	public function get_script_depends() {
		return array( 'csg-gsap', 'csg-scrolltrigger', 'csg-flip', 'csg-widget' );
	}

	public function get_style_depends() {
		return array( 'csg-widget' );
	}

	protected function register_controls() {
		$this->register_content_controls();
		$this->register_motion_controls();
		$this->register_layout_controls();
		$this->register_caption_controls();
	}

	private function register_content_controls() {
		$this->start_controls_section(
			'content_section',
			array(
				'label' => esc_html__( 'Content', 'codex-scroll-gallery' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'image',
			array(
				'label'   => esc_html__( 'Image', 'codex-scroll-gallery' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'label',
			array(
				'label'       => esc_html__( 'Editor label', 'codex-scroll-gallery' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Gallery image', 'codex-scroll-gallery' ),
				'label_block' => true,
			)
		);

		$repeater->add_control(
			'alt',
			array(
				'label'       => esc_html__( 'Alternative text', 'codex-scroll-gallery' ),
				'type'        => Controls_Manager::TEXT,
				'description' => esc_html__( 'Leave empty when the image is decorative.', 'codex-scroll-gallery' ),
				'label_block' => true,
			)
		);

		$repeater->add_control(
			'position',
			array(
				'label'   => esc_html__( 'Focal position', 'codex-scroll-gallery' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'center center',
				'options' => array(
					'center center' => esc_html__( 'Center', 'codex-scroll-gallery' ),
					'center top'    => esc_html__( 'Top', 'codex-scroll-gallery' ),
					'center bottom' => esc_html__( 'Bottom', 'codex-scroll-gallery' ),
					'left center'   => esc_html__( 'Left', 'codex-scroll-gallery' ),
					'right center'  => esc_html__( 'Right', 'codex-scroll-gallery' ),
				),
			)
		);

		$defaults = array();
		for ( $i = 1; $i <= 7; $i++ ) {
			$defaults[] = array(
				'label'    => sprintf( esc_html__( 'Gallery image %d', 'codex-scroll-gallery' ), $i ),
				'alt'      => '',
				'position' => 'center center',
				'image'    => array(
					'id'  => 0,
					'url' => CSG_URL . 'assets/demo/' . sprintf( '%02d.svg', $i ),
				),
			);
		}

		$this->add_control(
			'items',
			array(
				'label'       => esc_html__( 'Gallery images', 'codex-scroll-gallery' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => $defaults,
				'title_field' => '{{{ label }}}',
				'description' => esc_html__( 'Seven images produce the reference composition; odd counts work best.', 'codex-scroll-gallery' ),
			)
		);

		$this->add_control(
			'featured_index',
			array(
				'label'       => esc_html__( 'Featured image number', 'codex-scroll-gallery' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 1,
				'max'         => 20,
				'step'        => 1,
				'default'     => 4,
				'description' => esc_html__( 'The featured image expands to fill the viewport.', 'codex-scroll-gallery' ),
			)
		);

		$this->add_control(
			'caption',
			array(
				'label'       => esc_html__( 'Caption', 'codex-scroll-gallery' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 7,
				'default'     => esc_html__( 'Within this meticulously arranged AI-generated ensemble lies a tantalizing facade, captivating our gaze. Yet, as we search for the soul of human expression, we question whether algorithms can truly embody the essence of authentic art.', 'codex-scroll-gallery' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$this->add_control(
			'aria_label',
			array(
				'label'       => esc_html__( 'Section accessibility label', 'codex-scroll-gallery' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Featured image story', 'codex-scroll-gallery' ),
				'label_block' => true,
			)
		);

		$this->end_controls_section();
	}

	private function register_motion_controls() {
		$this->start_controls_section(
			'motion_section',
			array(
				'label' => esc_html__( 'Motion', 'codex-scroll-gallery' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'scroll_distance',
			array(
				'label'       => esc_html__( 'Scroll distance', 'codex-scroll-gallery' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => array( '%' ),
				'range'       => array(
					'%' => array( 'min' => 100, 'max' => 600, 'step' => 25 ),
				),
				'default'     => array( 'unit' => '%', 'size' => 300 ),
				'description' => esc_html__( '300% equals roughly three viewport heights while pinned.', 'codex-scroll-gallery' ),
			)
		);

		$this->add_control(
			'scroll_continuity',
			array(
				'label'       => esc_html__( 'Scroll continuity', 'codex-scroll-gallery' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 0.05,
				'max'         => 0.5,
				'step'        => 0.01,
				'default'     => 0.18,
				'description' => esc_html__( 'A short local ease, in seconds, that lets the motion decelerate after scrolling stops.', 'codex-scroll-gallery' ),
			)
		);

		$this->add_control(
			'image_zoom',
			array(
				'label'      => esc_html__( 'Starting image zoom', 'codex-scroll-gallery' ),
				'type'       => Controls_Manager::NUMBER,
				'min'        => 1,
				'max'        => 2.2,
				'step'       => 0.05,
				'default'    => 1.55,
			)
		);

		$this->add_control(
			'mobile_behavior',
			array(
				'label'   => esc_html__( 'Phones', 'codex-scroll-gallery' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'static',
				'options' => array(
					'static'  => esc_html__( 'Static final panel', 'codex-scroll-gallery' ),
					'animate' => esc_html__( 'Run full animation', 'codex-scroll-gallery' ),
				),
			)
		);

		$this->end_controls_section();
	}

	private function register_layout_controls() {
		$this->start_controls_section(
			'layout_style_section',
			array(
				'label' => esc_html__( 'Gallery', 'codex-scroll-gallery' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'background_color',
			array(
				'label'     => esc_html__( 'Background', 'codex-scroll-gallery' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#131417',
				'selectors' => array(
					'{{WRAPPER}} .csg-widget' => '--csg-background: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'base_height',
			array(
				'label'      => esc_html__( 'Small image height', 'codex-scroll-gallery' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'vh' ),
				'range'      => array(
					'vh' => array( 'min' => 10, 'max' => 35, 'step' => 1 ),
				),
				'default'         => array( 'unit' => 'vh', 'size' => 20 ),
				'tablet_default'  => array( 'unit' => 'vh', 'size' => 17 ),
				'mobile_default'  => array( 'unit' => 'vh', 'size' => 14 ),
				'selectors' => array(
					'{{WRAPPER}} .csg-widget' => '--csg-item-height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'size_factor',
			array(
				'label'      => esc_html__( 'Size progression', 'codex-scroll-gallery' ),
				'type'       => Controls_Manager::NUMBER,
				'min'        => 1,
				'max'        => 1.75,
				'step'       => 0.05,
				'default'    => 1.25,
				'selectors'  => array(
					'{{WRAPPER}} .csg-widget' => '--csg-size-factor: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'item_gap',
			array(
				'label'      => esc_html__( 'Image gap', 'codex-scroll-gallery' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 72, 'step' => 1 ),
				),
				'default'         => array( 'unit' => 'px', 'size' => 32 ),
				'tablet_default'  => array( 'unit' => 'px', 'size' => 22 ),
				'mobile_default'  => array( 'unit' => 'px', 'size' => 14 ),
				'selectors' => array(
					'{{WRAPPER}} .csg-widget' => '--csg-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'image_radius',
			array(
				'label'      => esc_html__( 'Image radius', 'codex-scroll-gallery' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 48, 'step' => 1 ),
				),
				'default'    => array( 'unit' => 'px', 'size' => 8 ),
				'selectors'  => array(
					'{{WRAPPER}} .csg-widget' => '--csg-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'final_darkness',
			array(
				'label'      => esc_html__( 'Final image darkness', 'codex-scroll-gallery' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( '%' ),
				'range'      => array(
					'%' => array( 'min' => 0, 'max' => 80, 'step' => 1 ),
				),
				'default'    => array( 'unit' => '%', 'size' => 50 ),
			)
		);

		$this->add_responsive_control(
			'entry_space',
			array(
				'label'      => esc_html__( 'Space before', 'codex-scroll-gallery' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'vh' ),
				'range'      => array(
					'vh' => array( 'min' => 0, 'max' => 80, 'step' => 1 ),
				),
				'default'   => array( 'unit' => 'vh', 'size' => 30 ),
				'selectors' => array(
					'{{WRAPPER}} .csg-widget' => '--csg-entry-space: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'exit_space',
			array(
				'label'      => esc_html__( 'Space after', 'codex-scroll-gallery' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'vh' ),
				'range'      => array(
					'vh' => array( 'min' => 0, 'max' => 80, 'step' => 1 ),
				),
				'default'   => array( 'unit' => 'vh', 'size' => 30 ),
				'selectors' => array(
					'{{WRAPPER}} .csg-widget' => '--csg-exit-space: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'full_bleed',
			array(
				'label'        => esc_html__( 'Break out to full viewport width', 'codex-scroll-gallery' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'codex-scroll-gallery' ),
				'label_off'    => esc_html__( 'No', 'codex-scroll-gallery' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->end_controls_section();
	}

	private function register_caption_controls() {
		$this->start_controls_section(
			'caption_style_section',
			array(
				'label' => esc_html__( 'Caption', 'codex-scroll-gallery' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'caption_color',
			array(
				'label'     => esc_html__( 'Text color', 'codex-scroll-gallery' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array(
					'{{WRAPPER}} .csg-caption' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'caption_typography',
				'selector' => '{{WRAPPER}} .csg-caption',
			)
		);

		$this->add_responsive_control(
			'caption_width',
			array(
				'label'      => esc_html__( 'Maximum width', 'codex-scroll-gallery' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'vw' ),
				'range'      => array(
					'px' => array( 'min' => 240, 'max' => 1100, 'step' => 10 ),
					'vw' => array( 'min' => 30, 'max' => 100, 'step' => 1 ),
				),
				'default'         => array( 'unit' => 'px', 'size' => 730 ),
				'tablet_default'  => array( 'unit' => 'vw', 'size' => 72 ),
				'mobile_default'  => array( 'unit' => 'vw', 'size' => 92 ),
				'selectors' => array(
					'{{WRAPPER}} .csg-widget' => '--csg-caption-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'caption_padding',
			array(
				'label'      => esc_html__( 'Position padding', 'codex-scroll-gallery' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'vw' ),
				'default'    => array(
					'top' => 52, 'right' => 52, 'bottom' => 52, 'left' => 52, 'unit' => 'px', 'isLinked' => true,
				),
				'mobile_default' => array(
					'top' => 24, 'right' => 24, 'bottom' => 24, 'left' => 24, 'unit' => 'px', 'isLinked' => true,
				),
				'selectors' => array(
					'{{WRAPPER}} .csg-widget' => '--csg-caption-pad-top: {{TOP}}{{UNIT}}; --csg-caption-pad-right: {{RIGHT}}{{UNIT}}; --csg-caption-pad-bottom: {{BOTTOM}}{{UNIT}}; --csg-caption-pad-left: {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'caption_alignment',
			array(
				'label'   => esc_html__( 'Alignment', 'codex-scroll-gallery' ),
				'type'    => Controls_Manager::CHOOSE,
				'options' => array(
					'left' => array( 'title' => esc_html__( 'Left', 'codex-scroll-gallery' ), 'icon' => 'eicon-text-align-left' ),
					'center' => array( 'title' => esc_html__( 'Center', 'codex-scroll-gallery' ), 'icon' => 'eicon-text-align-center' ),
					'right' => array( 'title' => esc_html__( 'Right', 'codex-scroll-gallery' ), 'icon' => 'eicon-text-align-right' ),
				),
				'default' => 'left',
				'selectors' => array(
					'{{WRAPPER}} .csg-caption' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$items    = ! empty( $settings['items'] ) && is_array( $settings['items'] ) ? array_values( $settings['items'] ) : array();

		if ( empty( $items ) ) {
			return;
		}

		$featured_index = max( 0, min( count( $items ) - 1, absint( $settings['featured_index'] ) - 1 ) );
		$distance       = isset( $settings['scroll_distance']['size'] ) ? absint( $settings['scroll_distance']['size'] ) : 300;
		$zoom           = isset( $settings['image_zoom'] ) ? (float) $settings['image_zoom'] : 1.55;
		$continuity     = isset( $settings['scroll_continuity'] ) ? (float) $settings['scroll_continuity'] : 0.18;
		$darkness       = isset( $settings['final_darkness']['size'] ) ? (float) $settings['final_darkness']['size'] : 50;
		$brightness     = max( 0.2, min( 1, 1 - ( $darkness / 100 ) ) );

		$data = array(
			'scrollDistance' => max( 100, min( 600, $distance ) ),
			'continuity'     => max( 0.05, min( 0.5, $continuity ) ),
			'imageZoom'      => max( 1, min( 2.2, $zoom ) ),
			'mobileBehavior' => 'animate' === $settings['mobile_behavior'] ? 'animate' : 'static',
		);

		$classes = array( 'csg-widget' );
		if ( 'yes' === $settings['full_bleed'] ) {
			$classes[] = 'csg-widget--fullbleed';
		}
		if ( 'animate' === $data['mobileBehavior'] ) {
			$classes[] = 'csg-widget--mobile-animate';
		}

		$this->add_render_attribute( 'root', 'class', $classes );
		$this->add_render_attribute( 'root', 'data-csg-settings', wp_json_encode( $data ) );
		$this->add_render_attribute(
			'root',
			'style',
			'--csg-final-brightness:' . esc_attr( (string) $brightness ) . ';--csg-section-vh:' . esc_attr( (string) ( 100 + $data['scrollDistance'] ) ) . ';'
		);

		$this->add_render_attribute( 'stage', 'class', 'csg-stage' );
		$this->add_render_attribute( 'stage', 'role', 'region' );
		$this->add_render_attribute( 'stage', 'aria-label', $settings['aria_label'] );
		?>
		<div <?php echo $this->get_render_attribute_string( 'root' ); ?>>
			<section <?php echo $this->get_render_attribute_string( 'stage' ); ?>>
				<div class="csg-gallery">
					<?php foreach ( $items as $index => $item ) :
						$distance_from_featured = abs( $index - $featured_index );
						$size_class = 's';
						if ( 0 === $distance_from_featured ) {
							$size_class = 'xl';
						} elseif ( 1 === $distance_from_featured ) {
							$size_class = 'l';
						} elseif ( 2 === $distance_from_featured ) {
							$size_class = 'm';
						}

						$image_url = ! empty( $item['image']['url'] ) ? $item['image']['url'] : '';
						$image_id  = ! empty( $item['image']['id'] ) ? absint( $item['image']['id'] ) : 0;
						$alt       = isset( $item['alt'] ) ? $item['alt'] : '';
						$position  = ! empty( $item['position'] ) ? $item['position'] : 'center center';
						$item_classes = array( 'csg-item', 'csg-item--' . $size_class );
						if ( $index === $featured_index ) {
							$item_classes[] = 'csg-item--featured';
						}
						?>
						<figure class="<?php echo esc_attr( implode( ' ', $item_classes ) ); ?>">
							<?php
							$image_attributes = array(
								'class'         => 'csg-image',
								'alt'           => $alt,
								'decoding'      => 'async',
								'draggable'     => 'false',
								'loading'       => $index === $featured_index ? 'eager' : 'lazy',
								'style'         => 'object-position:' . esc_attr( $position ) . ';',
							);

							if ( $index === $featured_index ) {
								$image_attributes['fetchpriority'] = 'high';
							}

							if ( $image_id ) {
								echo wp_get_attachment_image( $image_id, 'full', false, $image_attributes );
							} elseif ( $image_url ) {
								printf(
									'<img src="%1$s" class="csg-image" alt="%2$s" decoding="async" draggable="false" loading="%3$s" style="object-position:%4$s;"%5$s>',
									esc_url( $image_url ),
									esc_attr( $alt ),
									$index === $featured_index ? 'eager' : 'lazy',
									esc_attr( $position ),
									$index === $featured_index ? ' fetchpriority="high"' : ''
								);
							}
							?>
						</figure>
					<?php endforeach; ?>

					<?php if ( ! empty( $settings['caption'] ) ) : ?>
						<div class="csg-caption"><?php echo esc_html( $settings['caption'] ); ?></div>
					<?php endif; ?>
				</div>
			</section>
		</div>
		<?php
	}
}
