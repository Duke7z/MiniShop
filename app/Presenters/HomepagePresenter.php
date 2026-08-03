<?php

declare(strict_types=1);

namespace App\Presenters;

use Nette\Application\UI\Presenter;
use App\Model\ProductRepository;
use App\Model\CategoryRepository;
use Nette\Utils\Paginator;
use Nette\Application\UI\Form;

final class HomepagePresenter extends Presenter
{
    private const ITEMS_PER_PAGE = 6;

    public function __construct(
        private ProductRepository $productRepository,
        private CategoryRepository $categoryRepository,
    ) {
        parent::__construct();
    }

    public function renderDefault(
        int $page = 1,
        ?string $search = null,
        ?int $category = null,
        ?float $minPrice = null,
        ?float $maxPrice = null
    ): void {
        $filters = [
            'search' => $search,
            'category' => $category,
            'minPrice' => $minPrice,
            'maxPrice' => $maxPrice,
        ];

        $paginator = new Paginator();
        $paginator->setItemCount($this->productRepository->countSearch($filters));
        $paginator->setItemsPerPage(self::ITEMS_PER_PAGE);
        $paginator->setPage($page);

        $this->template->products = $this->productRepository->search(
            $filters,
            $paginator->getLength(),
            $paginator->getOffset()
        );
        $this->template->categories = $this->categoryRepository->findAll();
        $this->template->paginator = $paginator;
        $this->template->filters = $filters;
    }

    protected function createComponentSearchForm(): Form
    {
        $form = new Form();

        $form->addText('search', 'Search:')
            ->setHtmlAttribute('placeholder', 'Search products...')
            ->setHtmlAttribute('class', 'form-control');

        $categories = $this->categoryRepository->findAll();
        $categoryOptions = ['' => 'All Categories'];
        foreach ($categories as $cat) {
            $categoryOptions[$cat->id] = $cat->name;
        }

        $form->addSelect('category', 'Category:', $categoryOptions)
            ->setHtmlAttribute('class', 'form-select');

        $form->addText('minPrice', 'Min Price:')
            ->setHtmlType('number')
            ->setHtmlAttribute('step', '0.01')
            ->setHtmlAttribute('placeholder', '0.00')
            ->setHtmlAttribute('class', 'form-control');

        $form->addText('maxPrice', 'Max Price:')
            ->setHtmlType('number')
            ->setHtmlAttribute('step', '0.01')
            ->setHtmlAttribute('placeholder', '0.00')
            ->setHtmlAttribute('class', 'form-control');

        $form->addSubmit('submit', 'Filter')
            ->setHtmlAttribute('class', 'btn btn-primary');

        $form->addSubmit('reset', 'Reset')
            ->setHtmlAttribute('class', 'btn btn-secondary')
            ->onClick[] = function () {
                $this->redirect('default');
            };

        $form->onSuccess[] = [$this, 'searchFormSucceeded'];

        // Set default values from current filters
        if ($this->getParameter('search')) {
            $form->setDefaults(['search' => $this->getParameter('search')]);
        }
        if ($this->getParameter('category')) {
            $form->setDefaults(['category' => $this->getParameter('category')]);
        }
        if ($this->getParameter('minPrice')) {
            $form->setDefaults(['minPrice' => $this->getParameter('minPrice')]);
        }
        if ($this->getParameter('maxPrice')) {
            $form->setDefaults(['maxPrice' => $this->getParameter('maxPrice')]);
        }

        return $form;
    }

    /**
     * @param array<string, mixed> $data
     */
    public function searchFormSucceeded(Form $form, array $data): void
    {
        $params = ['page' => 1];

        if (!empty($data['search'])) {
            $params['search'] = $data['search'];
        }
        if (!empty($data['category'])) {
            $params['category'] = $data['category'];
        }
        if (!empty($data['minPrice'])) {
            $params['minPrice'] = $data['minPrice'];
        }
        if (!empty($data['maxPrice'])) {
            $params['maxPrice'] = $data['maxPrice'];
        }

        $this->redirect('default', $params);
    }
}
