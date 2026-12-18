/**
 * "Page Subtitle" document panel — edits the `subtitle` post meta on pages
 * (shown under the page name on Page Cards). Plain script, no build step;
 * uses only the wp.* globals the block editor already loads.
 */
( function ( wp ) {
	const { registerPlugin } = wp.plugins;
	const { PluginDocumentSettingPanel } = wp.editPost;
	const { TextControl } = wp.components;
	const { useSelect, useDispatch } = wp.data;
	const { createElement: el } = wp.element;

	function SubtitlePanel() {
		const { postType, subtitle } = useSelect( ( select ) => {
			const editor = select( 'core/editor' );
			return {
				postType: editor.getCurrentPostType(),
				subtitle: ( editor.getEditedPostAttribute( 'meta' ) || {} ).subtitle || '',
			};
		}, [] );
		const { editPost } = useDispatch( 'core/editor' );

		if ( 'page' !== postType ) {
			return null;
		}

		return el(
			PluginDocumentSettingPanel,
			{ name: 'lc-mjp2027-page-subtitle', title: 'Page Subtitle', className: 'lc-mjp2027-page-subtitle' },
			el( TextControl, {
				label: 'Subtitle',
				help: 'Shown under this page’s name on Page Cards.',
				value: subtitle,
				onChange: ( value ) => editPost( { meta: { subtitle: value } } ),
			} )
		);
	}

	registerPlugin( 'lc-mjp2027-page-subtitle', { render: SubtitlePanel } );
} )( window.wp );
