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
	"name": "link",
	"label": "Button",
	"type": "link",
	"linkTarget": false,
	"help": null
},
{
	"name": "items",
	"label": "Items",
	"type": "repeater",
	"fields": [
		{
			"name": "icon",
			"label": "Icon",
			"type": "select",
			"options": [
				{
					"label": "Award",
					"value": "award"
				},
				{
					"label": "Handshake",
					"value": "handshake"
				},
				{
					"label": "Shield",
					"value": "shield"
				},
				{
					"label": "Bolt",
					"value": "bolt"
				},
				{
					"label": "Solar panel",
					"value": "solar"
				},
				{
					"label": "Customer",
					"value": "user"
				},
				{
					"label": "Tick",
					"value": "check"
				}
			]
		},
		{
			"name": "text",
			"label": "Text",
			"type": "text"
		}
	],
	"emptyRow": {
		"icon": "",
		"text": ""
	},
	"layout": "row",
	"help": null
}
];

export default function Edit( { attributes, setAttributes, clientId } ) {
	const blockProps = useBlockProps( { className: 'container lc-mjp2027-editor-block' } );

	return <SchemaEdit title="Icon List" fields={ fields } blockProps={ blockProps } clientId={ clientId } attributes={ attributes } setAttributes={ setAttributes } />;
}
