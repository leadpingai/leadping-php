<?php

namespace Leadping\OpenApiClient\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Published article content, author, publication dates and search metadata.
*/
class BlogArticleResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $authorName Public display name of the article author, when provided.
    */
    private ?string $authorName = null;
    
    /**
     * @var string|null $category Editorial category assigned to the article, when present.
    */
    private ?string $category = null;
    
    /**
     * @var string|null $content Saved article body before server-side rendering.
    */
    private ?string $content = null;
    
    /**
     * @var DateTime|null $contentUpdatedAt UTC timestamp of the most recent editorial content update.
    */
    private ?DateTime $contentUpdatedAt = null;
    
    /**
     * @var string|null $coverImageAlt Alternative text describing the cover image.
    */
    private ?string $coverImageAlt = null;
    
    /**
     * @var int|null $coverImageHeight The processed cover image height in pixels, when known.
    */
    private ?int $coverImageHeight = null;
    
    /**
     * @var string|null $coverImageUrl URL of the article's cover image, when available.
    */
    private ?string $coverImageUrl = null;
    
    /**
     * @var int|null $coverImageWidth The processed cover image width in pixels, when known.
    */
    private ?int $coverImageWidth = null;
    
    /**
     * @var DateTime|null $createdAt UTC timestamp when the article was created.
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $excerpt Short plain-language preview of the article.
    */
    private ?string $excerpt = null;
    
    /**
     * @var string|null $id Unique Leadping identifier of the blog article.
    */
    private ?string $id = null;
    
    /**
     * @var string|null $imageProcessingError The latest background image processing failure, when present.
    */
    private ?string $imageProcessingError = null;
    
    /**
     * @var bool|null $imagesProcessing Whether saved image references are awaiting Engine processing.
    */
    private ?bool $imagesProcessing = null;
    
    /**
     * @var bool|null $isFeatured Whether the article is selected for featured placement.
    */
    private ?bool $isFeatured = null;
    
    /**
     * @var bool|null $isPublished Whether the article is currently published and available to public readers.
    */
    private ?bool $isPublished = null;
    
    /**
     * @var DateTime|null $lastPublishedAt UTC timestamp when the article last changed from unpublished to published.
    */
    private ?DateTime $lastPublishedAt = null;
    
    /**
     * @var string|null $metaDescription Optional article description used in search-engine metadata.
    */
    private ?string $metaDescription = null;
    
    /**
     * @var DateTime|null $modifiedAt UTC timestamp when the article was last modified.
    */
    private ?DateTime $modifiedAt = null;
    
    /**
     * @var DateTime|null $publishedAt UTC publication timestamp shown for the article, when set.
    */
    private ?DateTime $publishedAt = null;
    
    /**
     * @var string|null $renderedHtml Server-rendered and sanitized HTML for displaying the article.
    */
    private ?string $renderedHtml = null;
    
    /**
     * @var string|null $seoTitle Optional title used in search-engine metadata.
    */
    private ?string $seoTitle = null;
    
    /**
     * @var bool|null $shareOnFacebook Whether to create a Facebook post after publication.
    */
    private ?bool $shareOnFacebook = null;
    
    /**
     * @var bool|null $shareOnInstagram Whether to create a Instagram post after publication.
    */
    private ?bool $shareOnInstagram = null;
    
    /**
     * @var bool|null $shareOnLinkedIn Whether to create a LinkedIn post after publication.
    */
    private ?bool $shareOnLinkedIn = null;
    
    /**
     * @var bool|null $shareOnX Whether to create a X post after publication.
    */
    private ?bool $shareOnX = null;
    
    /**
     * @var string|null $slug URL slug used to retrieve the published article.
    */
    private ?string $slug = null;
    
    /**
     * @var array<BlogSocialPost>|null $socialPosts Publication attempts and provider post identifiers for each social platform.
    */
    private ?array $socialPosts = null;
    
    /**
     * @var string|null $title Public title of the article.
    */
    private ?string $title = null;
    
    /**
     * @var DateTime|null $unpublishedAt UTC timestamp when the article last changed from published to unpublished.
    */
    private ?DateTime $unpublishedAt = null;
    
    /**
     * Instantiates a new BlogArticleResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return BlogArticleResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): BlogArticleResponse {
        return new BlogArticleResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the authorName property value. Public display name of the article author, when provided.
     * @return string|null
    */
    public function getAuthorName(): ?string {
        return $this->authorName;
    }

    /**
     * Gets the category property value. Editorial category assigned to the article, when present.
     * @return string|null
    */
    public function getCategory(): ?string {
        return $this->category;
    }

    /**
     * Gets the content property value. Saved article body before server-side rendering.
     * @return string|null
    */
    public function getContent(): ?string {
        return $this->content;
    }

    /**
     * Gets the contentUpdatedAt property value. UTC timestamp of the most recent editorial content update.
     * @return DateTime|null
    */
    public function getContentUpdatedAt(): ?DateTime {
        return $this->contentUpdatedAt;
    }

    /**
     * Gets the coverImageAlt property value. Alternative text describing the cover image.
     * @return string|null
    */
    public function getCoverImageAlt(): ?string {
        return $this->coverImageAlt;
    }

    /**
     * Gets the coverImageHeight property value. The processed cover image height in pixels, when known.
     * @return int|null
    */
    public function getCoverImageHeight(): ?int {
        return $this->coverImageHeight;
    }

    /**
     * Gets the coverImageUrl property value. URL of the article's cover image, when available.
     * @return string|null
    */
    public function getCoverImageUrl(): ?string {
        return $this->coverImageUrl;
    }

    /**
     * Gets the coverImageWidth property value. The processed cover image width in pixels, when known.
     * @return int|null
    */
    public function getCoverImageWidth(): ?int {
        return $this->coverImageWidth;
    }

    /**
     * Gets the createdAt property value. UTC timestamp when the article was created.
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the excerpt property value. Short plain-language preview of the article.
     * @return string|null
    */
    public function getExcerpt(): ?string {
        return $this->excerpt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'authorName' => fn(ParseNode $n) => $o->setAuthorName($n->getStringValue()),
            'category' => fn(ParseNode $n) => $o->setCategory($n->getStringValue()),
            'content' => fn(ParseNode $n) => $o->setContent($n->getStringValue()),
            'contentUpdatedAt' => fn(ParseNode $n) => $o->setContentUpdatedAt($n->getDateTimeValue()),
            'coverImageAlt' => fn(ParseNode $n) => $o->setCoverImageAlt($n->getStringValue()),
            'coverImageHeight' => fn(ParseNode $n) => $o->setCoverImageHeight($n->getIntegerValue()),
            'coverImageUrl' => fn(ParseNode $n) => $o->setCoverImageUrl($n->getStringValue()),
            'coverImageWidth' => fn(ParseNode $n) => $o->setCoverImageWidth($n->getIntegerValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'excerpt' => fn(ParseNode $n) => $o->setExcerpt($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'imageProcessingError' => fn(ParseNode $n) => $o->setImageProcessingError($n->getStringValue()),
            'imagesProcessing' => fn(ParseNode $n) => $o->setImagesProcessing($n->getBooleanValue()),
            'isFeatured' => fn(ParseNode $n) => $o->setIsFeatured($n->getBooleanValue()),
            'isPublished' => fn(ParseNode $n) => $o->setIsPublished($n->getBooleanValue()),
            'lastPublishedAt' => fn(ParseNode $n) => $o->setLastPublishedAt($n->getDateTimeValue()),
            'metaDescription' => fn(ParseNode $n) => $o->setMetaDescription($n->getStringValue()),
            'modifiedAt' => fn(ParseNode $n) => $o->setModifiedAt($n->getDateTimeValue()),
            'publishedAt' => fn(ParseNode $n) => $o->setPublishedAt($n->getDateTimeValue()),
            'renderedHtml' => fn(ParseNode $n) => $o->setRenderedHtml($n->getStringValue()),
            'seoTitle' => fn(ParseNode $n) => $o->setSeoTitle($n->getStringValue()),
            'shareOnFacebook' => fn(ParseNode $n) => $o->setShareOnFacebook($n->getBooleanValue()),
            'shareOnInstagram' => fn(ParseNode $n) => $o->setShareOnInstagram($n->getBooleanValue()),
            'shareOnLinkedIn' => fn(ParseNode $n) => $o->setShareOnLinkedIn($n->getBooleanValue()),
            'shareOnX' => fn(ParseNode $n) => $o->setShareOnX($n->getBooleanValue()),
            'slug' => fn(ParseNode $n) => $o->setSlug($n->getStringValue()),
            'socialPosts' => fn(ParseNode $n) => $o->setSocialPosts($n->getCollectionOfObjectValues([BlogSocialPost::class, 'createFromDiscriminatorValue'])),
            'title' => fn(ParseNode $n) => $o->setTitle($n->getStringValue()),
            'unpublishedAt' => fn(ParseNode $n) => $o->setUnpublishedAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the id property value. Unique Leadping identifier of the blog article.
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the imageProcessingError property value. The latest background image processing failure, when present.
     * @return string|null
    */
    public function getImageProcessingError(): ?string {
        return $this->imageProcessingError;
    }

    /**
     * Gets the imagesProcessing property value. Whether saved image references are awaiting Engine processing.
     * @return bool|null
    */
    public function getImagesProcessing(): ?bool {
        return $this->imagesProcessing;
    }

    /**
     * Gets the isFeatured property value. Whether the article is selected for featured placement.
     * @return bool|null
    */
    public function getIsFeatured(): ?bool {
        return $this->isFeatured;
    }

    /**
     * Gets the isPublished property value. Whether the article is currently published and available to public readers.
     * @return bool|null
    */
    public function getIsPublished(): ?bool {
        return $this->isPublished;
    }

    /**
     * Gets the lastPublishedAt property value. UTC timestamp when the article last changed from unpublished to published.
     * @return DateTime|null
    */
    public function getLastPublishedAt(): ?DateTime {
        return $this->lastPublishedAt;
    }

    /**
     * Gets the metaDescription property value. Optional article description used in search-engine metadata.
     * @return string|null
    */
    public function getMetaDescription(): ?string {
        return $this->metaDescription;
    }

    /**
     * Gets the modifiedAt property value. UTC timestamp when the article was last modified.
     * @return DateTime|null
    */
    public function getModifiedAt(): ?DateTime {
        return $this->modifiedAt;
    }

    /**
     * Gets the publishedAt property value. UTC publication timestamp shown for the article, when set.
     * @return DateTime|null
    */
    public function getPublishedAt(): ?DateTime {
        return $this->publishedAt;
    }

    /**
     * Gets the renderedHtml property value. Server-rendered and sanitized HTML for displaying the article.
     * @return string|null
    */
    public function getRenderedHtml(): ?string {
        return $this->renderedHtml;
    }

    /**
     * Gets the seoTitle property value. Optional title used in search-engine metadata.
     * @return string|null
    */
    public function getSeoTitle(): ?string {
        return $this->seoTitle;
    }

    /**
     * Gets the shareOnFacebook property value. Whether to create a Facebook post after publication.
     * @return bool|null
    */
    public function getShareOnFacebook(): ?bool {
        return $this->shareOnFacebook;
    }

    /**
     * Gets the shareOnInstagram property value. Whether to create a Instagram post after publication.
     * @return bool|null
    */
    public function getShareOnInstagram(): ?bool {
        return $this->shareOnInstagram;
    }

    /**
     * Gets the shareOnLinkedIn property value. Whether to create a LinkedIn post after publication.
     * @return bool|null
    */
    public function getShareOnLinkedIn(): ?bool {
        return $this->shareOnLinkedIn;
    }

    /**
     * Gets the shareOnX property value. Whether to create a X post after publication.
     * @return bool|null
    */
    public function getShareOnX(): ?bool {
        return $this->shareOnX;
    }

    /**
     * Gets the slug property value. URL slug used to retrieve the published article.
     * @return string|null
    */
    public function getSlug(): ?string {
        return $this->slug;
    }

    /**
     * Gets the socialPosts property value. Publication attempts and provider post identifiers for each social platform.
     * @return array<BlogSocialPost>|null
    */
    public function getSocialPosts(): ?array {
        return $this->socialPosts;
    }

    /**
     * Gets the title property value. Public title of the article.
     * @return string|null
    */
    public function getTitle(): ?string {
        return $this->title;
    }

    /**
     * Gets the unpublishedAt property value. UTC timestamp when the article last changed from published to unpublished.
     * @return DateTime|null
    */
    public function getUnpublishedAt(): ?DateTime {
        return $this->unpublishedAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('authorName', $this->getAuthorName());
        $writer->writeStringValue('category', $this->getCategory());
        $writer->writeStringValue('content', $this->getContent());
        $writer->writeDateTimeValue('contentUpdatedAt', $this->getContentUpdatedAt());
        $writer->writeStringValue('coverImageAlt', $this->getCoverImageAlt());
        $writer->writeIntegerValue('coverImageHeight', $this->getCoverImageHeight());
        $writer->writeStringValue('coverImageUrl', $this->getCoverImageUrl());
        $writer->writeIntegerValue('coverImageWidth', $this->getCoverImageWidth());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('excerpt', $this->getExcerpt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('imageProcessingError', $this->getImageProcessingError());
        $writer->writeBooleanValue('imagesProcessing', $this->getImagesProcessing());
        $writer->writeBooleanValue('isFeatured', $this->getIsFeatured());
        $writer->writeBooleanValue('isPublished', $this->getIsPublished());
        $writer->writeDateTimeValue('lastPublishedAt', $this->getLastPublishedAt());
        $writer->writeStringValue('metaDescription', $this->getMetaDescription());
        $writer->writeDateTimeValue('modifiedAt', $this->getModifiedAt());
        $writer->writeDateTimeValue('publishedAt', $this->getPublishedAt());
        $writer->writeStringValue('renderedHtml', $this->getRenderedHtml());
        $writer->writeStringValue('seoTitle', $this->getSeoTitle());
        $writer->writeBooleanValue('shareOnFacebook', $this->getShareOnFacebook());
        $writer->writeBooleanValue('shareOnInstagram', $this->getShareOnInstagram());
        $writer->writeBooleanValue('shareOnLinkedIn', $this->getShareOnLinkedIn());
        $writer->writeBooleanValue('shareOnX', $this->getShareOnX());
        $writer->writeStringValue('slug', $this->getSlug());
        $writer->writeCollectionOfObjectValues('socialPosts', $this->getSocialPosts());
        $writer->writeStringValue('title', $this->getTitle());
        $writer->writeDateTimeValue('unpublishedAt', $this->getUnpublishedAt());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the authorName property value. Public display name of the article author, when provided.
     * @param string|null $value Value to set for the authorName property.
    */
    public function setAuthorName(?string $value): void {
        $this->authorName = $value;
    }

    /**
     * Sets the category property value. Editorial category assigned to the article, when present.
     * @param string|null $value Value to set for the category property.
    */
    public function setCategory(?string $value): void {
        $this->category = $value;
    }

    /**
     * Sets the content property value. Saved article body before server-side rendering.
     * @param string|null $value Value to set for the content property.
    */
    public function setContent(?string $value): void {
        $this->content = $value;
    }

    /**
     * Sets the contentUpdatedAt property value. UTC timestamp of the most recent editorial content update.
     * @param DateTime|null $value Value to set for the contentUpdatedAt property.
    */
    public function setContentUpdatedAt(?DateTime $value): void {
        $this->contentUpdatedAt = $value;
    }

    /**
     * Sets the coverImageAlt property value. Alternative text describing the cover image.
     * @param string|null $value Value to set for the coverImageAlt property.
    */
    public function setCoverImageAlt(?string $value): void {
        $this->coverImageAlt = $value;
    }

    /**
     * Sets the coverImageHeight property value. The processed cover image height in pixels, when known.
     * @param int|null $value Value to set for the coverImageHeight property.
    */
    public function setCoverImageHeight(?int $value): void {
        $this->coverImageHeight = $value;
    }

    /**
     * Sets the coverImageUrl property value. URL of the article's cover image, when available.
     * @param string|null $value Value to set for the coverImageUrl property.
    */
    public function setCoverImageUrl(?string $value): void {
        $this->coverImageUrl = $value;
    }

    /**
     * Sets the coverImageWidth property value. The processed cover image width in pixels, when known.
     * @param int|null $value Value to set for the coverImageWidth property.
    */
    public function setCoverImageWidth(?int $value): void {
        $this->coverImageWidth = $value;
    }

    /**
     * Sets the createdAt property value. UTC timestamp when the article was created.
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the excerpt property value. Short plain-language preview of the article.
     * @param string|null $value Value to set for the excerpt property.
    */
    public function setExcerpt(?string $value): void {
        $this->excerpt = $value;
    }

    /**
     * Sets the id property value. Unique Leadping identifier of the blog article.
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the imageProcessingError property value. The latest background image processing failure, when present.
     * @param string|null $value Value to set for the imageProcessingError property.
    */
    public function setImageProcessingError(?string $value): void {
        $this->imageProcessingError = $value;
    }

    /**
     * Sets the imagesProcessing property value. Whether saved image references are awaiting Engine processing.
     * @param bool|null $value Value to set for the imagesProcessing property.
    */
    public function setImagesProcessing(?bool $value): void {
        $this->imagesProcessing = $value;
    }

    /**
     * Sets the isFeatured property value. Whether the article is selected for featured placement.
     * @param bool|null $value Value to set for the isFeatured property.
    */
    public function setIsFeatured(?bool $value): void {
        $this->isFeatured = $value;
    }

    /**
     * Sets the isPublished property value. Whether the article is currently published and available to public readers.
     * @param bool|null $value Value to set for the isPublished property.
    */
    public function setIsPublished(?bool $value): void {
        $this->isPublished = $value;
    }

    /**
     * Sets the lastPublishedAt property value. UTC timestamp when the article last changed from unpublished to published.
     * @param DateTime|null $value Value to set for the lastPublishedAt property.
    */
    public function setLastPublishedAt(?DateTime $value): void {
        $this->lastPublishedAt = $value;
    }

    /**
     * Sets the metaDescription property value. Optional article description used in search-engine metadata.
     * @param string|null $value Value to set for the metaDescription property.
    */
    public function setMetaDescription(?string $value): void {
        $this->metaDescription = $value;
    }

    /**
     * Sets the modifiedAt property value. UTC timestamp when the article was last modified.
     * @param DateTime|null $value Value to set for the modifiedAt property.
    */
    public function setModifiedAt(?DateTime $value): void {
        $this->modifiedAt = $value;
    }

    /**
     * Sets the publishedAt property value. UTC publication timestamp shown for the article, when set.
     * @param DateTime|null $value Value to set for the publishedAt property.
    */
    public function setPublishedAt(?DateTime $value): void {
        $this->publishedAt = $value;
    }

    /**
     * Sets the renderedHtml property value. Server-rendered and sanitized HTML for displaying the article.
     * @param string|null $value Value to set for the renderedHtml property.
    */
    public function setRenderedHtml(?string $value): void {
        $this->renderedHtml = $value;
    }

    /**
     * Sets the seoTitle property value. Optional title used in search-engine metadata.
     * @param string|null $value Value to set for the seoTitle property.
    */
    public function setSeoTitle(?string $value): void {
        $this->seoTitle = $value;
    }

    /**
     * Sets the shareOnFacebook property value. Whether to create a Facebook post after publication.
     * @param bool|null $value Value to set for the shareOnFacebook property.
    */
    public function setShareOnFacebook(?bool $value): void {
        $this->shareOnFacebook = $value;
    }

    /**
     * Sets the shareOnInstagram property value. Whether to create a Instagram post after publication.
     * @param bool|null $value Value to set for the shareOnInstagram property.
    */
    public function setShareOnInstagram(?bool $value): void {
        $this->shareOnInstagram = $value;
    }

    /**
     * Sets the shareOnLinkedIn property value. Whether to create a LinkedIn post after publication.
     * @param bool|null $value Value to set for the shareOnLinkedIn property.
    */
    public function setShareOnLinkedIn(?bool $value): void {
        $this->shareOnLinkedIn = $value;
    }

    /**
     * Sets the shareOnX property value. Whether to create a X post after publication.
     * @param bool|null $value Value to set for the shareOnX property.
    */
    public function setShareOnX(?bool $value): void {
        $this->shareOnX = $value;
    }

    /**
     * Sets the slug property value. URL slug used to retrieve the published article.
     * @param string|null $value Value to set for the slug property.
    */
    public function setSlug(?string $value): void {
        $this->slug = $value;
    }

    /**
     * Sets the socialPosts property value. Publication attempts and provider post identifiers for each social platform.
     * @param array<BlogSocialPost>|null $value Value to set for the socialPosts property.
    */
    public function setSocialPosts(?array $value): void {
        $this->socialPosts = $value;
    }

    /**
     * Sets the title property value. Public title of the article.
     * @param string|null $value Value to set for the title property.
    */
    public function setTitle(?string $value): void {
        $this->title = $value;
    }

    /**
     * Sets the unpublishedAt property value. UTC timestamp when the article last changed from published to unpublished.
     * @param DateTime|null $value Value to set for the unpublishedAt property.
    */
    public function setUnpublishedAt(?DateTime $value): void {
        $this->unpublishedAt = $value;
    }

}
