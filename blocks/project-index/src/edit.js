import { useBlockProps } from '@wordpress/block-editor';
import SchemaEdit from '../../_shared/SchemaEdit';

const fields = [
{
	"name": "showFilter",
	"label": "Show work-type filter",
	"type": "toggle",
	"help": null
}
];

export default function Edit( { attributes, setAttributes, clientId } ) {
	const blockProps = useBlockProps( { className: 'container lc-mjp2027-editor-block' } );

	return <SchemaEdit title="Project Index" fields={ fields } blockProps={ blockProps } clientId={ clientId } attributes={ attributes } setAttributes={ setAttributes } />;
}
