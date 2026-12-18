import { useBlockProps } from '@wordpress/block-editor';
import SchemaEdit from '../../_shared/SchemaEdit';

const fields = [
{
	"name": "variant",
	"label": "Style",
	"type": "select",
	"options": [
		{
			"label": "Split — text and image",
			"value": "split"
		},
		{
			"label": "Banner — full-width background",
			"value": "banner"
		}
	],
	"help": null
},
{
	"name": "preTitle",
	"label": "Pre-title",
	"type": "text",
	"help": "Small line above the heading (banner only).",
	showIf: ( a ) => 'banner' === a.variant,
},
{
	"name": "title",
	"label": "Heading",
	"type": "text",
	"help": "Leave blank to use the page title."
},
{
	"name": "intro",
	"label": "Intro",
	"type": "textarea",
	"help": null
},
{
	"name": "link",
	"label": "Button",
	"type": "link",
	"linkTarget": true,
	"help": null
},
{
	"name": "showPhone",
	"label": "Show “Call us” button",
	"type": "toggle",
	"help": null
},
{
	"name": "showBadges",
	"label": "Show accreditation badges",
	"type": "toggle",
	"help": null
},
{
	"name": "image",
	"label": "Image",
	"type": "image",
	"help": "Split: right-hand image (falls back to the page’s featured image). Banner: background."
}
];

export default function Edit( { attributes, setAttributes, clientId } ) {
	const blockProps = useBlockProps( { className: 'container lc-mjp2027-editor-block' } );

	return <SchemaEdit title="Hero" fields={ fields } blockProps={ blockProps } clientId={ clientId } attributes={ attributes } setAttributes={ setAttributes } />;
}
