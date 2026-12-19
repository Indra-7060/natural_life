<?php

namespace Config;

/**
 * Starting content for the text blocks of the designed pages (About, Our Story, FAQ,
 * Low GI Science, Contact). Each entry becomes a row in `page_sections` the first time
 * its page is viewed or opened in the admin, and from then on is edited in
 * Admin → Pages like any other section. Editing this file does not change rows that
 * already exist.
 *
 * In headings, words wrapped in *asterisks* are shown in the accent style.
 */
final class DesignContent
{
    /**
     * Sections whose content appears on a different address than their page's own slug
     * (the "Our Profile" page feeds both /about-naturalife and /our-story). Keys ending
     * in "*" match by prefix.
     */
    public const SHOWN_ON = [
        'about-naturalife' => ['hero' => 'our-story', 'story-*' => 'our-story', 'journey' => 'our-story', 'ourstory-belief' => 'our-story'],
    ];

    /** Public path where a section is shown. */
    public static function pathFor(string $pageSlug, string $sectionKey): string
    {
        foreach (self::SHOWN_ON[$pageSlug] ?? [] as $key => $path) {
            if ($key === $sectionKey || (str_ends_with($key, '*') && str_starts_with($sectionKey, rtrim($key, '*')))) {
                return $path;
            }
        }

        return $pageSlug === 'home' ? '/' : $pageSlug;
    }

    /** True for sections whose heading supports *accent* words (the designed pages). */
    public static function usesAccent(string $pageSlug, string $sectionKey): bool
    {
        return isset(self::SECTIONS[$pageSlug][$sectionKey]);
    }

    public const SECTIONS = [
        'about-naturalife' => [
            'profile-hero' => [
                'admin_label' => 'About page — header',
                'eyebrow'     => 'About Sugarlif',
                'heading'     => 'A food company for the *family table.*',
                'body'        => '<p>Natural Life Speciality Pvt. Ltd. makes and sells Low GI food products under the Sugarlif brand, from Pune, Maharashtra.</p>',
            ],
            'profile-who' => [
                'admin_label' => 'About page — Who we are',
                'eyebrow'     => 'Who we are',
                'heading'     => 'More than food. *A better way of living.*',
                'body'        => '<p>We describe ourselves as pioneers of Low GI food in India. In practice, that means working on the foods families buy every week.</p><p>Our range covers Low GI sugar, jaggery and whole wheat atta, along with forest honey and traditional sweets. Each one is meant to slot into the kitchen you already have.</p>',
                'image'       => 'pages/about-story.png',
                'image_alt'   => 'Sugarlif brand image from the About page',
                'items'       => [
                    ['value' => '2015', 'label' => 'The year the Sugarlif brand began'],
                    ['value' => '7', 'label' => 'Products in the current range'],
                    ['value' => '1:1', 'label' => 'Swap for regular sugar in any recipe'],
                ],
            ],
            'profile-values' => [
                'admin_label' => 'About page — How we work (4 cards)',
                'eyebrow'     => 'How we work',
                'heading'     => 'Four things we hold to',
                'items'       => [
                    ['title' => 'Research first', 'text' => 'Our technology comes from long-term research and has been evaluated by laboratories in Canada, the USA, Australia and India, as reported by Sugarlif.'],
                    ['title' => 'Taste intact', 'text' => 'If it does not taste like the food you know, it has not earned a place in your kitchen.'],
                    ['title' => 'Careful manufacturing', 'text' => 'Made at a dedicated facility in Maharashtra that Sugarlif states is certified to the BRC Global Standard for Food Safety.'],
                    ['title' => 'Honest about limits', 'text' => 'Our products are foods, not medicines. We say so plainly.'],
                ],
            ],
            'profile-team' => [
                'admin_label' => 'About page — Team heading (people come from Admin → Team)',
                'eyebrow'     => 'Leadership',
                'heading'     => 'The people behind Sugarlif',
            ],
            'profile-certs' => [
                'admin_label' => 'About page — Certifications heading (list comes from Admin → Certifications)',
                'eyebrow'     => 'Independent validation',
                'heading'     => 'Certified and *tested.*',
                'cta_label'   => 'About our certifications',
                'cta_url'     => '/certification',
            ],
            'profile-cta' => [
                'admin_label' => 'About page — closing banner',
                'heading'     => 'Read the story behind the science.',
                'body'        => '<p>How one question led to years of research.</p>',
                'cta_label'   => 'Our story',
                'cta_url'     => '/our-story',
            ],
            'ourstory-belief' => [
                'admin_label' => 'Our Story page — What we believe',
                'eyebrow'     => 'What we believe',
                'heading'     => 'Make the food people already eat *a little better.*',
                'body'        => '<p>Nobody should have to choose between the taste they grew up with and the choices they want to make for their family.</p><p>So we do not ask anyone to cook differently. We work on the staples themselves and leave the recipes, and the memories attached to them, exactly as they are.</p>',
                'items'       => [
                    ['label' => 'Explore the range', 'url' => '/shop'],
                    ['label' => 'About the company', 'url' => '/about-naturalife'],
                ],
            ],
        ],
        'glycemic-index' => [
            'gi-hero' => [
                'admin_label' => 'Page header',
                'eyebrow'     => 'Low GI Science',
                'heading'     => 'Science behind *better everyday food.*',
                'body'        => '<p>What the glycemic index measures, why families pay attention to it, and how Sugarlif applies it to the staples in an Indian kitchen.</p>',
            ],
            'gi-innovation' => [
                'admin_label' => 'Sugarlif’s innovation (list rows = ingredients)',
                'eyebrow'     => '04 · Sugarlif’s innovation',
                'heading'     => 'Real cane sugar, *reconsidered.*',
                'body'        => '<p>Sugarlif Low GI Sugar begins as cane sugar. It is treated with water-based extracts of herbs and spices found in most Indian kitchens.</p><p>According to Sugarlif, the process can be applied to raw, refined, granular, powdered and liquid cane sugar, with no change in flavour and no bitter aftertaste. The same thinking now extends to jaggery and whole wheat atta.</p>',
                'cta_label'   => 'See Low GI Sugar',
                'cta_url'     => '/product/sugarlif-low-gi-diet-sugar',
                'items'       => [['name' => 'Fenugreek'], ['name' => 'Turmeric'], ['name' => 'Black pepper'], ['name' => 'Ginger'], ['name' => 'Cinnamon'], ['name' => 'Gooseberry'], ['name' => 'Pomegranate']],
            ],
            'gi-research' => [
                'admin_label' => 'Research and validation (4 steps)',
                'eyebrow'     => '05 · Research and validation',
                'heading'     => 'What Sugarlif reports',
                'body'        => '<p>These statements come from Sugarlif’s own published information. Certificates and detailed reports are available from the company on request.</p>',
                'items'       => [
                    ['title' => 'Research', 'text' => 'Developed from Dr. C. K. Nandagopalan’s research into low GI formulation across carbohydrate foods.'],
                    ['title' => 'Evaluation', 'text' => 'Evaluated by GI Labs (Canada), the Whistler Center for Carbohydrate Research (USA), and institutions in Australia and India.'],
                    ['title' => 'GI value', 'text' => 'Sugarlif states that its Low GI Sugar has a glycemic index below 50, tested by GI Labs, Canada.'],
                    ['title' => 'Manufacturing', 'text' => 'Made at a dedicated facility in Maharashtra that Sugarlif states is certified to the BRC Global Standard for Food Safety.'],
                ],
            ],
            'gi-note' => [
                'admin_label' => 'Health note and buttons',
                'body'        => '<p><strong>Sugarlif products are foods, not medicines.</strong> They are not intended to diagnose, treat, cure or prevent any disease. If you are managing diabetes or another health condition, talk to your doctor before changing your diet.</p>',
                'items'       => [
                    ['label' => 'Request certificates', 'url' => '/contact-us'],
                    ['label' => 'Read the FAQ', 'url' => '/faq'],
                ],
            ],
        ],
        'faq' => [
            'faq-hero' => [
                'admin_label' => 'Page header',
                'eyebrow'     => 'Frequently asked questions',
                'heading'     => 'Questions, *answered plainly.*',
                'body'        => '<p>Short, honest answers about Low GI food, our products and ordering.</p>',
            ],
            'faq-groups' => [
                'admin_label' => 'Group titles: row 1 = questions, row 2 = orders (questions come from Admin → FAQs; order answers from Settings)',
                'items'       => [['title' => 'Sugarlif & Low GI'], ['title' => 'Orders & delivery']],
            ],
            'faq-note' => [
                'admin_label' => 'Health note and contact link',
                'heading'     => 'Still have a question?',
                'body'        => '<p><strong>Sugarlif products are foods, not medicines.</strong> They are not intended to diagnose, treat, cure or prevent any disease. If you are managing diabetes or another health condition, talk to your doctor before changing your diet.</p>',
                'cta_label'   => 'Contact us',
                'cta_url'     => '/contact-us',
            ],
        ],
        'contact-us' => [
            'contact-hero' => [
                'admin_label' => 'Page header',
                'eyebrow'     => 'Contact us',
                'heading'     => 'We would love to *hear from you.*',
                'body'        => '<p>Questions about a product, an order, or where to find Sugarlif near you? Send us a note or call.</p>',
            ],
            'contact-form' => [
                'admin_label' => 'Message form (list rows = topics in the dropdown)',
                'heading'     => 'Send a message',
                'items'       => [['topic' => 'A product question'], ['topic' => 'An order'], ['topic' => 'Certificates and reports'], ['topic' => 'Wholesale or retail supply'], ['topic' => 'Something else']],
            ],
        ],
    ];
}
