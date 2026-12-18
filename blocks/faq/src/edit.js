import { useBlockProps } from '@wordpress/block-editor';
import SchemaEdit from '../../_shared/SchemaEdit';

const fields = [
	{ name: 'title', label: 'Heading', type: 'text' },
	{ name: 'intro', label: 'Intro', type: 'textarea' },
	{
		name: 'faqItems',
		label: 'Questions',
		type: 'repeater',
		fields: [
			{ name: 'question', label: 'Question', type: 'text' },
			{ name: 'answer', label: 'Answer', type: 'textarea' },
		],
		emptyRow: { question: '', answer: '' },
		layout: 'column',
	},
];

export default function Edit( { attributes, setAttributes, clientId } ) {
	const blockProps = useBlockProps( { className: 'container lc-mjp2027-editor-block' } );

	return <SchemaEdit title="FAQ" fields={ fields } blockProps={ blockProps } clientId={ clientId } attributes={ attributes } setAttributes={ setAttributes } />;
}
