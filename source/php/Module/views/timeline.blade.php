<div>
    @if (!$hideTitle && !empty($post_title))
		@typography([
			'element' => 'h2',
			"classList" => [
                            "timeline-title"
                        ]
		])
			{!! apply_filters('the_title', $post_title) !!}
		@endtypography
    @endif
    
	@timeline(['events' => $events])
	@endtimeline
</div>
