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
	"name": "content",
	"label": "Text",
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
	"name": "showPhone",
	"label": "Show a “Call” button beside the main button",
	"type": "toggle",
	"help": null
},
{
	"name": "image",
	"label": "Background image",
	"type": "image",
	"help": "Leave blank for the default photo."
}
];

export default function Edit( { attributes, setAttributes, clientId } ) {
	const blockProps = useBlockProps( { className: 'container lc-mjp2027-editor-block' } );

	return <SchemaEdit title="CTA Banner" fields={ fields } blockProps={ blockProps } clientId={ clientId } attributes={ attributes } setAttributes={ setAttributes } />;
}
