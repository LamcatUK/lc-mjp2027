import { useBlockProps } from '@wordpress/block-editor';
import SchemaEdit from '../../_shared/SchemaEdit';

const fields = [
{
	"name": "layout",
	"label": "Layout",
	"type": "select",
	"options": [
		{
			"label": "Image cards",
			"value": "image"
		},
		{
			"label": "Link list",
			"value": "list"
		},
		{
			"label": "Link list, heading beside",
			"value": "list-split"
		}
	],
	"help": null
},
{
	"name": "source",
	"label": "Pages",
	"type": "select",
	"options": [
		{
			"label": "Child pages of a parent",
			"value": "children"
		},
		{
			"label": "Hand-picked pages",
			"value": "manual"
		}
	],
	"help": null
},
{
	"name": "parent",
	"label": "Parent page",
	"type": "post",
	"postType": "page",
	"help": "Leave blank to use the child pages of the page this block is on.",
	showIf: ( a ) => 'children' === a.source,
},
{
	"name": "pages",
	"label": "Pages",
	"type": "postlist",
	"postType": "page",
	"help": null,
	showIf: ( a ) => 'manual' === a.source,
},
{
	"name": "title",
	"label": "Heading",
	"type": "text",
	"help": null
},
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
			"label": "H3",
			"value": "h3"
		}
	],
	"help": null
},
{
	"name": "smallHeading",
	"label": "Smaller heading (keeps the heading level)",
	"type": "toggle",
	"help": null
},
{
	"name": "headingAlign",
	"label": "Heading alignment",
	"type": "select",
	"options": [
		{
			"label": "Centre",
			"value": "center"
		},
		{
			"label": "Left",
			"value": "left"
		}
	],
	"help": null
},
{
	"name": "intro",
	"label": "Intro",
	"type": "textarea",
	"help": null
}
];

export default function Edit( { attributes, setAttributes, clientId } ) {
	const blockProps = useBlockProps( { className: 'container lc-mjp2027-editor-block' } );

	return <SchemaEdit title="Page Cards" fields={ fields } blockProps={ blockProps } clientId={ clientId } attributes={ attributes } setAttributes={ setAttributes } />;
}
