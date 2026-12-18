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
	"name": "count",
	"label": "Case studies to draw from",
	"type": "number",
	"help": null
},
{
	"name": "link",
	"label": "Button",
	"type": "link",
	"linkTarget": false,
	"help": null
}
];

export default function Edit( { attributes, setAttributes, clientId } ) {
	const blockProps = useBlockProps( { className: 'container lc-mjp2027-editor-block' } );

	return <SchemaEdit title="Project Carousel" fields={ fields } blockProps={ blockProps } clientId={ clientId } attributes={ attributes } setAttributes={ setAttributes } />;
}
