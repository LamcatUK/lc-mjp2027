import { useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor';
import SchemaEdit from '../../_shared/SchemaEdit';

const fields = [
{
	"name": "headingLevel",
	"label": "Heading level",
	"type": "select",
	"options": [
		{
			"label": "H2",
			"value": "h2"
		},
		{
			"label": "H1",
			"value": "h1"
		}
	],
	"help": null
},
{
	"name": "order",
	"label": "Order",
	"type": "select",
	"options": [
		{
			"label": "Text then image",
			"value": "text-image"
		},
		{
			"label": "Image then text",
			"value": "image-text"
		}
	],
	"help": null
},
{
	"name": "split",
	"label": "Split",
	"type": "select",
	"options": [
		{
			"label": "50 / 50",
			"value": "50-50"
		},
		{
			"label": "60 / 40",
			"value": "60-40"
		}
	],
	"help": null
},
{
	"name": "shadow",
	"label": "Image shadow",
	"type": "toggle",
	"help": null
},
{
	"name": "title",
	"label": "Heading",
	"type": "text",
	"help": null
},
{
	"name": "cta",
	"label": "Button",
	"type": "link",
	"linkTarget": true,
	"help": null
},
{
	"name": "image",
	"label": "Image",
	"type": "image",
	"help": null
}
];

export default function Edit( { attributes, setAttributes, clientId } ) {
	const blockProps = useBlockProps( { className: 'container lc-mjp2027-editor-block' } );
	const innerBlocksProps = useInnerBlocksProps(
		{ className: 'lc-mjp2027-editor-field__control lc-mjp2027-inner-content' },
		{
			allowedBlocks: [ 'core/paragraph', 'core/list', 'core/heading', 'core/spacer' ],
			template: [ [ 'core/paragraph' ] ],
			templateLock: false,
		}
	);

	return (
		<SchemaEdit title="Text & Image" fields={ fields } blockProps={ blockProps } clientId={ clientId } attributes={ attributes } setAttributes={ setAttributes }>
			<div className="lc-mjp2027-editor-field">
				<label className="lc-mjp2027-editor-field__label">Content</label>
				<div { ...innerBlocksProps } />
			</div>
		</SchemaEdit>
	);
}
