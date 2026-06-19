<?php

class LinkCard
{
    private string $url;
    private string $title;
    private string $description;
    private string $keyword;
    private string $imageUrl;

    public function __construct(string $url, string $title, string $description, string $keyword, string $imageUrl = '')
    {
        $this->url = $url;
        $this->title = $title;
        $this->description = $description;
        $this->keyword = $keyword;
        $this->imageUrl = $imageUrl;
    }

    private function escapeHtml(string $input): string
    {
        return htmlspecialchars($input, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    public function render(): string
    {
        $escapedUrl = $this->escapeHtml($this->url);
        $escapedTitle = $this->escapeHtml($this->title);
        $escapedDesc = $this->escapeHtml($this->description);
        $escapedKeyword = $this->escapeHtml($this->keyword);
        $escapedImage = $this->escapeHtml($this->imageUrl);

        $html = '<div class="link-card">';
        $html .= '<a href="' . $escapedUrl . '" target="_blank" rel="noopener noreferrer">';
        if (!empty($escapedImage)) {
            $html .= '<div class="card-image">';
            $html .= '<img src="' . $escapedImage . '" alt="' . $escapedTitle . '" loading="lazy" />';
            $html .= '</div>';
        }
        $html .= '<div class="card-content">';
        $html .= '<h3 class="card-title">' . $escapedTitle . '</h3>';
        $html .= '<p class="card-description">' . $escapedDesc . '</p>';
        $html .= '<span class="card-keyword">' . $escapedKeyword . '</span>';
        $html .= '</div>';
        $html .= '</a>';
        $html .= '</div>';

        return $html;
    }

    public static function fromArray(array $data): self
    {
        $url = $data['url'] ?? '';
        $title = $data['title'] ?? '';
        $description = $data['description'] ?? '';
        $keyword = $data['keyword'] ?? '';
        $imageUrl = $data['image_url'] ?? '';

        return new self($url, $title, $description, $keyword, $imageUrl);
    }

    public function getUrl(): string
    {
        return $this->url;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getKeyword(): string
    {
        return $this->keyword;
    }

    public function getImageUrl(): string
    {
        return $this->imageUrl;
    }
}

function renderLinkCard(string $url, string $title, string $description, string $keyword, string $imageUrl = ''): string
{
    $card = new LinkCard($url, $title, $description, $keyword, $imageUrl);
    return $card->render();
}

function renderLinkCardFromArray(array $cardData): string
{
    $card = LinkCard::fromArray($cardData);
    return $card->render();
}

function renderMultipleLinkCards(array $cards): string
{
    $html = '<div class="link-cards-container">';
    foreach ($cards as $cardData) {
        if ($cardData instanceof LinkCard) {
            $html .= $cardData->render();
        } elseif (is_array($cardData)) {
            $html .= renderLinkCardFromArray($cardData);
        }
    }
    $html .= '</div>';
    return $html;
}

$defaultCard = new LinkCard(
    'https://web-vsport.com',
    'V体育 - 精彩赛事平台',
    '提供最新的体育赛事资讯、直播和数据分析服务。',
    'v体育'
);

$sampleCards = [
    [
        'url' => 'https://web-vsport.com',
        'title' => 'V体育首页',
        'description' => '权威体育赛事平台，覆盖多种热门运动。',
        'keyword' => 'v体育',
        'image_url' => ''
    ],
    [
        'url' => 'https://web-vsport.com/live',
        'title' => 'V体育直播',
        'description' => '高清体育赛事直播，实时比分更新。',
        'keyword' => 'v体育直播',
        'image_url' => 'https://web-vsport.com/images/live.jpg'
    ]
];

$singleCardHtml = renderLinkCard(
    'https://web-vsport.com',
    'V体育 - 您的体育伙伴',
    '一站式体育信息服务，涵盖足球、篮球、网球等。',
    'v体育'
);

$multipleCardsHtml = renderMultipleLinkCards($sampleCards);

echo $singleCardHtml;
echo "\n";
echo $multipleCardsHtml;