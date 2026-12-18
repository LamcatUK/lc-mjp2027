import { __ } from '@wordpress/i18n';
import { MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';
import { Button, SelectControl, TextControl, TextareaControl, ToggleControl } from '@wordpress/components';
import EditorBlockShell from './EditorBlockShell';
import PostTypePicker from './PostTypePicker';
import RepeaterField from './RepeaterField';
import SiteUrlInput from './SiteUrlInput';

/**
 * Declarative editing UI for a native block: describe the fields once and this
 * renders the same always-live inputs add_block.sh generates, inside
 * EditorBlockShell, without a hand-written edit.js per block.
 *
 * Field types and the attributes they read/write (`name` is the prefix):
 *   text / textarea / number / toggle  -> `name`
 *   select                              -> `name`   (options: [ { label, value } ])
 *   image                               -> `nameId`, `nameUrl`, `nameAlt`
 *   link                                -> `nameText`, `nameUrl`, `nameTarget` (boolean, only with linkTarget: true)
 *   post                                -> `name`   (a post ID, via PostTypePicker; postType)
 *   postlist                            -> `name`   (array of post IDs; postType)
 *   gallery                             -> `nameIds`, `nameUrls` (parallel arrays of attachment IDs and thumbnail URLs)
 *   repeater                            -> `name`   (array of rows; fields/emptyRow as RepeaterField)
 * Any field may carry `help` and `showIf: ( attributes ) => boolean`.
 *
 * @param {Object}   props
 * @param {string}   props.title         Block name shown in the title bar.
 * @param {Object[]} props.fields        Field descriptors, see above.
 * @param {Object}   props.blockProps    useBlockProps() result.
 * @param {string}   props.clientId      Block clientId.
 * @param {Object}   props.attributes    Block attributes.
 * @param {Function} props.setAttributes Block setAttributes.
 * @param {*}        [props.children]    Extra editing UI rendered after the fields (e.g. InnerBlocks).
 */
export default function SchemaEdit( { title, fields, blockProps, clientId, attributes, setAttributes, children } ) {
	return (
		<EditorBlockShell blockProps={ blockProps } clientId={ clientId } title={ title }>
			{ fields
				.filter( ( field ) => ! field.showIf || field.showIf( attributes ) )
				.map( ( field ) => (
					<Field key={ field.name } field={ field } attributes={ attributes } setAttributes={ setAttributes } />
				) ) }
			{ children }
		</EditorBlockShell>
	);
}

function Wrap( { label, help, children } ) {
	return (
		<div className="lc-mjp2027-editor-field">
			{ label && <label className="lc-mjp2027-editor-field__label">{ label }</label> }
			<div className="lc-mjp2027-editor-field__control">{ children }</div>
			{ help && <p className="lc-mjp2027-editor-field__help">{ help }</p> }
		</div>
	);
}

function Field( { field, attributes, setAttributes } ) {
	const { name, label, type, help } = field;

	switch ( type ) {
		case 'textarea':
			return (
				<div className="lc-mjp2027-editor-field">
					<TextareaControl label={ label } help={ help } value={ attributes[ name ] || '' } onChange={ ( v ) => setAttributes( { [ name ]: v } ) } />
				</div>
			);

		case 'number':
			return (
				<div className="lc-mjp2027-editor-field">
					<TextControl
						type="number"
						label={ label }
						help={ help }
						value={ attributes[ name ] ?? '' }
						onChange={ ( v ) => setAttributes( { [ name ]: '' === v ? 0 : Number( v ) } ) }
					/>
				</div>
			);

		case 'select':
			return (
				<div className="lc-mjp2027-editor-field">
					<SelectControl label={ label } help={ help } value={ attributes[ name ] } options={ field.options } onChange={ ( v ) => setAttributes( { [ name ]: v } ) } />
				</div>
			);

		case 'toggle':
			return (
				<div className="lc-mjp2027-editor-field">
					<ToggleControl label={ label } help={ help } checked={ !! attributes[ name ] } onChange={ ( v ) => setAttributes( { [ name ]: v } ) } />
				</div>
			);

		case 'image':
			return (
				<Wrap label={ label } help={ help }>
					<MediaUploadCheck>
						<MediaUpload
							allowedTypes={ [ 'image' ] }
							value={ attributes[ `${ name }Id` ] }
							onSelect={ ( media ) =>
								setAttributes( {
									[ `${ name }Id` ]: media.id,
									[ `${ name }Url` ]: media.url,
									[ `${ name }Alt` ]: media.alt || '',
								} )
							}
							render={ ( { open } ) => (
								<>
									{ attributes[ `${ name }Url` ] && (
										<img src={ attributes[ `${ name }Url` ] } alt="" style={ { maxWidth: '200px', display: 'block', marginBottom: '8px' } } />
									) }
									<Button variant="secondary" onClick={ open }>
										{ attributes[ `${ name }Url` ] ? __( 'Replace image', 'lc-mjp2027' ) : __( 'Select image', 'lc-mjp2027' ) }
									</Button>
									{ attributes[ `${ name }Url` ] && (
										<Button
											variant="link"
											isDestructive
											style={ { marginLeft: '12px' } }
											onClick={ () => setAttributes( { [ `${ name }Id` ]: 0, [ `${ name }Url` ]: '', [ `${ name }Alt` ]: '' } ) }
										>
											{ __( 'Remove', 'lc-mjp2027' ) }
										</Button>
									) }
								</>
							) }
						/>
					</MediaUploadCheck>
				</Wrap>
			);

		case 'link':
			return (
				<Wrap label={ label } help={ help }>
					<TextControl
						label={ __( 'Button text', 'lc-mjp2027' ) }
						value={ attributes[ `${ name }Text` ] || '' }
						onChange={ ( v ) => setAttributes( { [ `${ name }Text` ]: v } ) }
					/>
					<span className="lc-mjp2027-editor-field__label">{ __( 'URL', 'lc-mjp2027' ) }</span>
					<SiteUrlInput value={ attributes[ `${ name }Url` ] } onChange={ ( v ) => setAttributes( { [ `${ name }Url` ]: v } ) } />
					{ field.linkTarget && (
						<ToggleControl
							label={ __( 'Open in a new tab', 'lc-mjp2027' ) }
							checked={ !! attributes[ `${ name }Target` ] }
							onChange={ ( v ) => setAttributes( { [ `${ name }Target` ]: v } ) }
						/>
					) }
				</Wrap>
			);

		case 'post':
			return (
				<div className="lc-mjp2027-editor-field">
					<PostTypePicker label={ label } postType={ field.postType } value={ attributes[ name ] } help={ help } onChange={ ( id ) => setAttributes( { [ name ]: id } ) } />
				</div>
			);

		case 'postlist': {
			const ids = attributes[ name ] || [];
			return (
				<Wrap label={ label } help={ help }>
					{ ids.map( ( id, index ) => (
						<div key={ `${ id }-${ index }` } style={ { display: 'flex', gap: '8px', alignItems: 'flex-end', marginBottom: '8px' } }>
							<div style={ { flex: 1 } }>
								<PostTypePicker
									label={ `${ index + 1 }` }
									postType={ field.postType }
									value={ id }
									onChange={ ( next ) => setAttributes( { [ name ]: ids.map( ( v, i ) => ( i === index ? next : v ) ) } ) }
								/>
							</div>
							<Button
								variant="secondary"
								isDestructive
								size="small"
								onClick={ () => setAttributes( { [ name ]: ids.filter( ( v, i ) => i !== index ) } ) }
							>
								{ __( 'Remove', 'lc-mjp2027' ) }
							</Button>
						</div>
					) ) }
					<Button variant="secondary" onClick={ () => setAttributes( { [ name ]: [ ...ids, 0 ] } ) }>
						{ __( 'Add item', 'lc-mjp2027' ) }
					</Button>
				</Wrap>
			);
		}

		case 'gallery': {
			const ids = attributes[ `${ name }Ids` ] || [];
			const urls = attributes[ `${ name }Urls` ] || [];
			return (
				<Wrap label={ label } help={ help }>
					<MediaUploadCheck>
						<MediaUpload
							gallery
							multiple
							addToGallery={ false }
							allowedTypes={ [ 'image' ] }
							value={ ids }
							onSelect={ ( items ) =>
								setAttributes( {
									[ `${ name }Ids` ]: items.map( ( item ) => item.id ),
									[ `${ name }Urls` ]: items.map( ( item ) => item.sizes?.thumbnail?.url || item.url ),
								} )
							}
							render={ ( { open } ) => (
								<>
									<div style={ { display: 'flex', flexWrap: 'wrap', gap: '4px', marginBottom: '8px' } }>
										{ urls.map( ( url, index ) => (
											<img key={ `${ url }-${ index }` } src={ url } alt="" style={ { width: '64px', height: '64px', objectFit: 'cover' } } />
										) ) }
									</div>
									<Button variant="secondary" onClick={ open }>
										{ ids.length ? __( 'Edit gallery', 'lc-mjp2027' ) : __( 'Select images', 'lc-mjp2027' ) }
									</Button>
								</>
							) }
						/>
					</MediaUploadCheck>
				</Wrap>
			);
		}

		case 'repeater':
			return (
				<div className="lc-mjp2027-editor-field">
					<RepeaterField
						label={ label }
						value={ attributes[ name ] }
						onChange={ ( rows ) => setAttributes( { [ name ]: rows } ) }
						fields={ field.fields }
						emptyRow={ field.emptyRow }
						layout={ field.layout }
					/>
				</div>
			);

		default:
			return (
				<div className="lc-mjp2027-editor-field">
					<TextControl label={ label } help={ help } value={ attributes[ name ] || '' } onChange={ ( v ) => setAttributes( { [ name ]: v } ) } />
				</div>
			);
	}
}
