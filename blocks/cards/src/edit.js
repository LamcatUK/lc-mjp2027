import { useBlockProps } from '@wordpress/block-editor';
import SchemaEdit from '../../_shared/SchemaEdit';

const fields = [
{
	"name": "variant",
	"label": "Style",
	"type": "select",
	"options": [
		{
			"label": "Cards — title and text",
			"value": "cards"
		},
		{
			"label": "Numbered steps",
			"value": "numbered"
		},
		{
			"label": "Panels — two white boxes with longer text",
			"value": "panels"
		},
		{
			"label": "Tick strip — short items",
			"value": "ticks"
		}
	],
	"help": null
},
{
	"name": "columns",
	"label": "Columns",
	"type": "select",
	"options": [
		{
			"label": "2",
			"value": "2"
		},
		{
			"label": "3",
			"value": "3"
		},
		{
			"label": "4",
			"value": "4"
		}
	],
	"help": null,
	showIf: ( a ) => 'cards' === a.variant,
},
{
	"name": "title",
	"label": "Heading",
	"type": "text",
	"help": null
},
{
	"name": "headingAlign",
	"label": "Heading alignment",
	"type": "select",
	"options": [
		{
			"label": "Left",
			"value": "left"
		},
		{
			"label": "Centre",
			"value": "center"
		}
	],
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
	"label": "Items",
	"type": "repeater",
	"fields": [
		{
			"name": "title",
			"label": "Title",
			"type": "text"
		},
		{
			"name": "content",
			"label": "Text",
			"type": "textarea"
		},
		{
			"name": "link",
			"label": "Link",
			"type": "link"
		}
	],
	"emptyRow": {
		"title": "",
		"content": "",
		"link": "",
		"linkText": ""
	},
	"layout": "column",
	"help": null
}
];

export default function Edit( { attributes, setAttributes, clientId } ) {
	const blockProps = useBlockProps( { className: 'container lc-mjp2027-editor-block' } );

	return <SchemaEdit title="Cards" fields={ fields } blockProps={ blockProps } clientId={ clientId } attributes={ attributes } setAttributes={ setAttributes } />;
}
