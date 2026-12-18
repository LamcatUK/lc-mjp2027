import { useBlockProps } from '@wordpress/block-editor';
import SchemaEdit from '../../_shared/SchemaEdit';

const fields = [
{
	"name": "title",
	"label": "Heading",
	"type": "text",
	"help": null
},
{
	"name": "intro",
	"label": "Intro",
	"type": "textarea",
	"help": null
},
{
	"name": "items",
	"label": "Testimonials",
	"type": "repeater",
	"fields": [
		{
			"name": "quote",
			"label": "Quote",
			"type": "textarea"
		},
		{
			"name": "attribution",
			"label": "Attribution",
			"type": "text"
		}
	],
	"emptyRow": {
		"quote": "",
		"attribution": ""
	},
	"layout": "column",
	"help": null
},
{
	"name": "showReviews",
	"label": "Show Google reviews panel",
	"type": "toggle",
	"help": null
},
{
	"name": "reviewUrl",
	"label": "“Write a review” URL",
	"type": "text",
	"help": null,
	showIf: ( a ) => a.showReviews,
}
];

export default function Edit( { attributes, setAttributes, clientId } ) {
	const blockProps = useBlockProps( { className: 'container lc-mjp2027-editor-block' } );

	return <SchemaEdit title="Testimonials" fields={ fields } blockProps={ blockProps } clientId={ clientId } attributes={ attributes } setAttributes={ setAttributes } />;
}
