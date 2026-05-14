<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HmhProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categoryBooks = [
            1 => [
                ['The Lantern Kingdom', 'A young mapmaker follows a glowing river to restore magic stolen from a sleeping mountain realm.'],
                ['Crown of Ash and Ivy', 'An exiled heir bargains with forest spirits to reclaim a throne guarded by firebound knights.'],
                ['The Dragon Below Wintermere', 'A village healer discovers an ancient dragon beneath the ice and must stop a royal hunt.'],
                ['Moonspell Apprentice', 'A reluctant student learns lunar magic while a shadow court gathers beneath the city.'],
                ['The Glass Griffin', 'A courier protects a fragile magical creature that can reveal the kingdom’s forgotten truth.'],
                ['Thorns of the Star Queen', 'A gardener enters a cursed palace where every rose remembers a fallen ruler.'],
                ['The Ember Gate', 'Two siblings cross a burning portal to rescue their father from a warlock’s bargain.'],
                ['Songs of the Hollow Tower', 'A bard’s forbidden melody awakens ghosts who know the route to a vanished city.'],
                ['The Silver Oak Pact', 'Forest guardians choose an ordinary baker to defend their sacred tree from invaders.'],
                ['Storms Over Wyvern Bay', 'A fisher girl bonds with a wyvern as pirates chase a weather-controlling jewel.'],
                ['The Clockwork Sorcerer', 'A mage builds mechanical spells to fight an army that consumes living magic.'],
                ['River of Sleeping Giants', 'Travelers follow a enchanted river where ancient giants dream beneath the water.'],
                ['The Last Rune Keeper', 'A scribe must decode the final rune before a demon army crosses the border.'],
                ['Palace of Mist and Mirrors', 'A thief trapped in a shifting palace must steal her own reflection to escape.'],
                ['The Witch of Briar Crossing', 'A misunderstood witch and a lost prince uncover a curse binding two rival towns.'],
                ['The Phoenix Cartographer', 'A burned map returns to life, guiding explorers toward a phoenix’s hidden sanctuary.'],
                ['Blade of the Dawn Vale', 'A novice warrior carries a sunlit blade against monsters born from permanent night.'],
            ],
            2 => [
                ['Orbit of the Silent Sun', 'A survey crew finds a dark star transmitting memories from civilizations that never existed.'],
                ['The Martian Orchard', 'Colonists growing food beneath Mars discover roots spreading toward an ancient buried machine.'],
                ['Signal from Europa Deep', 'A marine biologist answers a message from under Europa’s ice and risks first contact.'],
                ['The Android Librarian', 'A library robot preserves banned human stories after an empire deletes emotional history.'],
                ['Colony Ship Meridian', 'Passengers wake early on a drifting colony ship where the navigation AI has vanished.'],
                ['Neon Weather', 'A climate hacker manipulates city storms while corporations auction sunlight to the highest bidder.'],
                ['The Quantum Detective', 'A detective investigates murders committed across alternate timelines by the same impossible suspect.'],
                ['Stars Without Permission', 'Teen pilots steal a starship to rescue miners stranded near a collapsing moon.'],
                ['Memory Market', 'A courier sells artificial memories until one package reveals her erased childhood.'],
                ['The Terraformer’s Child', 'A child born during planetary engineering hears warnings from the world being transformed.'],
                ['Cities of the Red Comet', 'Nomads chase a habitable comet where rival cities fight for water and oxygen.'],
                ['The Last Human Algorithm', 'An old programmer hides the final free human mind inside a forbidden machine network.'],
                ['Gravity Garden', 'A botanist creates floating forests on Venus while sabotage threatens the colony dome.'],
                ['The Blue Planet Archive', 'Explorers return to Earth and discover an archive claiming humanity came from elsewhere.'],
                ['Engine Room Eden', 'A mechanic finds a living ecosystem growing inside a warship’s damaged engine.'],
                ['The Saturn Treaty', 'Diplomats negotiate peace among moons while a hidden fleet prepares to break orbit.'],
                ['Children of the Light-Speed Train', 'Passengers born aboard a relativistic train question whether their destination still exists.'],
            ],
            3 => [
                ['The Clockmaker’s Alibi', 'A detective studies broken clocks after a respected inventor is accused of murder at midnight.'],
                ['Murder at Low Tide', 'A seaside inspector follows footprints that vanish before the tide can erase them.'],
                ['The Vanishing Violinist', 'A musician disappears during a concert, leaving one impossible note and twelve suspects.'],
                ['Letters from Room Seven', 'A hotel clerk finds anonymous letters predicting crimes before guests report them.'],
                ['The Orchard House Secret', 'An inheritance dispute turns deadly when hidden tunnels reveal a decades-old family crime.'],
                ['Death in the Reading Room', 'A librarian investigates when a rare-book collector dies beside a missing manuscript.'],
                ['The Missing Heir of Blackwell', 'A private investigator tracks a missing heir through forged wills and locked gardens.'],
                ['The Baker Street Cipher', 'A modern codebreaker follows a Victorian cipher tied to a forgotten jewel theft.'],
                ['The Lighthouse Witness', 'A keeper claims he saw a murder committed by someone already declared dead.'],
                ['The Museum of False Faces', 'A curator uncovers stolen identities after a masquerade guest is found poisoned.'],
                ['The Rainy Platform', 'A commuter disappears from a crowded train platform during a storm and camera blackout.'],
                ['The House with No Footsteps', 'Police find a body in a sealed mansion with dust undisturbed around every door.'],
                ['The Last Page Clue', 'A novelist hides the name of a real killer inside her unfinished final chapter.'],
                ['The Crimson Umbrella', 'A red umbrella links three strangers to a bank robbery and a buried betrayal.'],
                ['The Chapel Bell Mystery', 'A village bell rings by itself each night before another secret is exposed.'],
                ['The Silent Auction', 'A stolen painting resurfaces at auction, but every bidder has a motive for murder.'],
                ['The Locked Greenhouse', 'A botanist dies inside a locked greenhouse where every plant points to a suspect.'],
            ],
            4 => [
                ['Letters from Willow Lane', 'Two neighbors exchange misdelivered letters and slowly discover the courage to meet.'],
                ['A Season in Provence', 'A chef rebuilding her career falls for a vineyard owner guarding family secrets.'],
                ['The Bookshop Promise', 'A widowed bookseller and a travel writer restore a shop and their belief in love.'],
                ['Summer at Blue Harbor', 'Old friends reunite at a coastal inn and confront the choice that separated them.'],
                ['The Pianist’s Second Chance', 'A concert pianist returns home and reconnects with the teacher who never stopped believing.'],
                ['Roses for Clara', 'A florist agrees to plan a grand wedding while falling for the bride’s quiet brother.'],
                ['The Lighthouse Letter', 'A historian finds a century-old love letter that mirrors her own unexpected romance.'],
                ['Coffee at Midnight', 'Two night-shift workers share coffee, secrets, and a plan to change their lives.'],
                ['The Map to Us', 'A cartographer and photographer follow an old map across Scotland and into each other’s hearts.'],
                ['Snowfall at Juniper Lodge', 'A lodge manager and stranded architect clash, then collaborate during a Christmas snowstorm.'],
                ['The Tailor of Rose Street', 'A gifted tailor repairs a wedding dress and a broken engagement.'],
                ['When the Violin Played', 'A street musician’s song reconnects two former classmates after years of missed chances.'],
                ['The Orchard Wedding', 'A wedding planner returns home and falls for the farmer trying to save the orchard.'],
                ['Harbor Lights Home', 'A nurse and boatbuilder rebuild a damaged pier while learning to trust again.'],
                ['The Paris Recipe', 'A pastry apprentice in Paris finds love while chasing her grandmother’s lost recipe.'],
                ['Dancing in August Rain', 'A dance instructor and single parent prepare for a festival neither expected to love.'],
                ['The Promise at Table Nine', 'A restaurant owner honors an old promise and finds romance with a reserved food critic.'],
            ],
            5 => [
                ['Roads of the Roman Empire', 'An accessible history of Roman roads, trade routes, military movement, and imperial communication.'],
                ['Queens Who Changed Europe', 'Profiles of influential queens whose diplomacy, ambition, and leadership shaped European kingdoms.'],
                ['The Silk Road Ledger', 'A narrative history of merchants, ideas, religions, and goods crossing Asia’s great trade routes.'],
                ['Voices from the Trenches', 'Personal accounts and context from soldiers, nurses, and families during the First World War.'],
                ['The Age of Exploration', 'A concise study of voyages, navigation, trade, conquest, and cultural exchange from 1400 onward.'],
                ['Castles and Crowns', 'A vivid guide to medieval castles, royal power, warfare, daily life, and noble rivalries.'],
                ['The Printing Press Revolution', 'How movable type transformed religion, science, politics, education, and public debate.'],
                ['Cities of Ancient Egypt', 'A history of Egyptian urban life, temples, administration, artisans, and the Nile’s influence.'],
                ['The Viking Sea Routes', 'Explores Viking navigation, settlement, raiding, trade, shipbuilding, and cultural legacy.'],
                ['Revolutions and Republics', 'Compares major revolutions and how citizens challenged monarchy, empire, and inequality.'],
                ['The Hidden Tudor Court', 'A close look at servants, spies, artists, advisors, and intrigue behind Tudor power.'],
                ['Maps That Made Nations', 'Shows how maps influenced borders, exploration, identity, conflict, and empire building.'],
                ['Women of the Renaissance', 'Stories of artists, scholars, patrons, rulers, and writers who shaped Renaissance culture.'],
                ['The Steam Century', 'How steam power changed factories, railways, cities, labor, and global trade.'],
                ['Empires of the Steppe', 'A survey of nomadic empires, horse culture, warfare, diplomacy, and Eurasian exchange.'],
                ['The Cold War Desk', 'A readable account of diplomacy, espionage, propaganda, technology, and tense global alliances.'],
            ],
            6 => [
                ['The One-Hour Habit', 'A practical guide to building small routines that improve focus, energy, and consistency.'],
                ['Calm Under Pressure', 'Simple techniques for managing stress, thinking clearly, and responding well during difficult moments.'],
                ['The Clear Mind Method', 'Exercises for reducing mental clutter, setting priorities, and making better daily decisions.'],
                ['Confidence by Practice', 'A step-by-step approach to building confidence through preparation, reflection, and repeated action.'],
                ['The Productive Morning', 'Design a morning routine that supports meaningful work, health, and fewer distractions.'],
                ['Better Boundaries', 'Clear advice for protecting time, communicating limits, and maintaining respectful relationships.'],
                ['The Focus Reset', 'A short guide to attention, deep work, digital distraction, and sustainable concentration.'],
                ['Small Wins Journal', 'Prompts and strategies for tracking progress, motivation, gratitude, and personal growth.'],
                ['Speak with Purpose', 'Communication tools for clearer meetings, honest conversations, and more confident presentations.'],
                ['The Resilient Week', 'A weekly planning system for balancing ambition, rest, setbacks, and personal priorities.'],
                ['Money Habits Made Simple', 'Practical steps for budgeting, saving, reducing waste, and making thoughtful financial choices.'],
                ['Declutter Your Decisions', 'A guide to simplifying choices, reducing overwhelm, and creating repeatable personal systems.'],
                ['Energy Before Everything', 'Wellbeing strategies centered on sleep, movement, nutrition, breaks, and realistic daily planning.'],
                ['The Courage Notebook', 'Exercises for facing fear, naming goals, and taking steady action despite uncertainty.'],
                ['Listen First', 'A relationship guide focused on empathy, active listening, repair, and stronger everyday connection.'],
                ['The Slow Productivity Plan', 'A calmer approach to meaningful output, fewer commitments, and healthier work rhythms.'],
            ],
        ];

        $productId = 1;

        foreach ($categoryBooks as $categoryId => $books) {
            foreach ($books as [$title, $description]) {
                if ($productId > 100) {
                    break 2;
                }

                DB::table('hmh_product')->updateOrInsert(
                    ['product_id' => $productId],
                    [
                        'product_id' => $productId,
                        'title' => $title,
                        'description' => $description,
                        'category_id' => $categoryId,
                        'price' => $this->priceFor($productId),
                    ]
                );

                $productId++;
            }
        }
    }

    private function priceFor(int $productId): float
    {
        return round(7.99 + (($productId * 137) % 1800) / 100, 2);
    }
}
