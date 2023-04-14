<?php

namespace Botble\Quickquote\Forms;

use Botble\Base\Forms\FormAbstract;
use Botble\Base\Enums\BaseStatusEnum;
use Botble\Quickquote\Http\Requests\QuickquoteRequest;
use Botble\Quickquote\Models\Quickquote;

class QuickquoteForm extends FormAbstract
{

    /**
     * {@inheritDoc}
     */
    public function buildForm()
    {
        $this
            ->setupModel(new Quickquote)
            ->setValidatorClass(QuickquoteRequest::class)
            ->withCustomFields()
            ->addMetaBoxes([
                'information' => [
                    'title'      => 'Thông tin Quick Quote',
                    'content'    => view('plugins/quickquote::quickquote-info', ['contact' => $this->getModel()])->render(),
                    'attributes' => [
                        'style' => 'margin-top: 0',
                    ],
                ]
               
            ])
            ->add('status', 'customSelect', [
                'label'      => trans('core/base::tables.status'),
                'label_attr' => ['class' => 'control-label required'],
                'attr'       => [
                    'class' => 'form-control select-full',
                ],
                'choices'    => BaseStatusEnum::labels(),
            ])
            ->setBreakFieldPoint('status');
    }
}
