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
	"name": "rows",
	"label": "Rows",
	"type": "repeater",
	"fields": [
		{
			"name": "label",
			"label": "Label",
			"type": "text"
		},
		{
			"name": "value",
			"label": "Value",
			"type": "text"
		}
	],
	"emptyRow": {
		"label": "",
		"value": ""
	},
	"layout": "row",
	"help": null
}
];

export default function Edit( { attributes, setAttributes, clientId } ) {
	const blockProps = useBlockProps( { className: 'container lc-mjp2027-editor-block' } );

	return <SchemaEdit title="Project Facts" fields={ fields } blockProps={ blockProps } clientId={ clientId } attributes={ attributes } setAttributes={ setAttributes } />;
}
