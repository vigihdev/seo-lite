<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Renderers\SchemaOrg;

use Spatie\SchemaOrg\Schema;
use Vigihdev\WpSeoLite\Contracts\Renderers\LocalBusinessRendererInterface;
use Vigihdev\WpSeoLite\Contracts\SchemaOrg\AggregateRatingInterface;
use Vigihdev\WpSeoLite\DTOs\SchemaOrg\AggregateRatingDto;
use Vigihdev\WpSeoLite\DTOs\SchemaOrg\LocalBusiness\{GeoCoordinatesDto, LocalBusinessProfileDto, OpeningHoursSpecificationDto, PostalAddressDto};
use Vigihdev\WpSeoLite\Contracts\SchemaOrg\LocalBusiness\{GeoCoordinatesInterface, LocalBusinessProfileInterface, PostalAddressInterface};
use Vigihdev\WpSeoLite\DTOs\SchemaOrg\ReviewDto;

final class LocalBusinessRenderer extends BaseSchemaOrgRenderer implements LocalBusinessRendererInterface
{

    /**
     *
     * @param LocalBusinessProfileDto $businessProfile
     * @param ?PostalAddressDto $address
     * @param ?GeoCoordinatesDto $geo
     * @param ?AggregateRatingDto $aggregateRating
     * @param ReviewDto[] $review
     * @param OpeningHoursSpecificationDto[] $openingHours
     * @return void
     */
    public function __construct(
        private readonly LocalBusinessProfileInterface $businessProfile,
        private readonly ?PostalAddressInterface $address = null,
        private readonly ?GeoCoordinatesInterface $geo = null,
        private readonly ?AggregateRatingInterface $aggregateRating = null,
        private readonly array $review = [],
        private readonly array $openingHours = [],
    ) {}

    public function render(): string
    {

        $profile = $this->businessProfile;
        $localBusiness = Schema::localBusiness()
            ->setProperty('@id', $this->schemaIdGenerator('localBusiness'))
            ->name($profile->getName())
            ->url($profile->getUrl())
            ->email($profile->getEmail())
            ->priceRange($profile->getPriceRange())
            ->telephone($profile->getTelephone())
            ->image($profile->getImage());

        if ($this->address) {
            $localBusiness->address(
                Schema::postalAddress()
                    ->streetAddress($this->address->getStreetAddress())
                    ->addressLocality($this->address->getAddressLocality())
                    ->addressRegion($this->address->getAddressRegion())
                    ->postalCode($this->address->getPostalCode())
                    ->addressCountry($this->address->getAddressCountry())
            );
        }

        if ($this->geo) {
            $localBusiness->geo(
                Schema::geoCoordinates()
                    ->latitude($this->geo->getLatitude())
                    ->longitude($this->geo->getLongitude())
            );
        }

        if (!empty($this->openingHours)) {
            $openingHours = [];
            foreach ($this->openingHours as $opening) {
                if ($opening instanceof OpeningHoursSpecificationDto) {
                    $openingHours[] = Schema::openingHoursSpecification()
                        ->dayOfWeek($opening->getDayOfWeek())
                        ->opens($opening->getOpens())
                        ->closes($opening->getCloses());
                }
            }

            if (!empty($openingHours)) {
                $localBusiness->openingHoursSpecification($openingHours);
            }
        }

        if ($this->aggregateRating) {
            $localBusiness->aggregateRating(
                Schema::aggregateRating()
                    ->bestRating($this->aggregateRating->getBestRating())
                    ->worstRating($this->aggregateRating->getWorstRating())
                    ->ratingCount($this->aggregateRating->getRatingCount())
                    ->ratingValue($this->aggregateRating->getRatingValue())
                    ->reviewCount($this->aggregateRating->getReviewCount())
            );

            if (!empty($this->review)) {
                $reviews = [];
                foreach ($this->review as $review) {
                    if ($review instanceof ReviewDto) {
                        $reviews[] = Schema::review()
                            ->author(
                                Schema::person()
                                    ->name($review->getAuthor()->getName())
                                    ->url($review->getAuthor()->getUrl())
                            )
                            ->reviewRating(
                                Schema::rating()
                                    ->bestRating($review->getReviewRating()->getBestRating())
                                    ->ratingValue($review->getReviewRating()->getRatingValue())
                                    ->worstRating($this->aggregateRating->getWorstRating())
                            )
                            ->datePublished($review->getDatePublished())
                            ->reviewBody($review->getReviewBody());
                    }
                }

                if (!empty($reviews)) {
                    $localBusiness->review($reviews);
                }
            }
        }

        return $localBusiness->toScript();
    }
}
