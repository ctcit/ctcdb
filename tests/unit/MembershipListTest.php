<?php

use PHPUnit\Framework\TestCase;

class MembershipListTest extends TestCase
{
    public function testPreferredPhoneInBothLists()
    {
        helper(['url', 'utilities']);
        $member = (object) [
            'firstName' => 'Test', 'lastName' => 'Member',
            'address1' => '', 'address2' => '', 'city' => '', 'postcode' => '',
            'primaryEmail' => 'member@example.org', 'secondaryEmail' => '',
            'homePhone' => '111', 'mobilePhone' => '222', 'workPhone' => '333 & 444',
        ];

        foreach (['Mobile' => '222', 'Home' => '111', 'Work' => '333 &amp; 444'] as $preference => $number) {
            $member->preferredPhoneEnum = $preference;
            $list = view('membershipList', [
                'membersBySurname' => [$member], 'membersByFirstName' => [$member],
                'printableListBySurnameUrl' => 'surname', 'printableListByFirstnameUrl' => 'first',
            ]);
            $print = view('printableMembershipList', ['members' => [$member], 'surnameFirst' => true]);
            preg_match_all('~<td class="col1"[^>]*>([^<]*)</td>~', $list, $phones);
            $this->assertSame([$number, $number], $phones[1]);
            $this->assertStringContainsString('<td class="col1">' . $number . '</td>', $print);
        }
    }

    public function testMissingPreferenceOrNumberUsesHomeThenMobile()
    {
        $member = (object) ['homePhone' => '111', 'mobilePhone' => '222', 'workPhone' => '333'];
        helper('utilities');
        $this->assertSame('111', membershipListPhone($member));
        $member->preferredPhoneEnum = 'Mobile';
        $member->mobilePhone = ' ';
        $this->assertSame('111', membershipListPhone($member));
        $member->homePhone = null;
        $this->assertSame('', membershipListPhone($member));
        $member->preferredPhoneEnum = 'Work';
        $member->workPhone = '';
        $member->mobilePhone = '222';
        $this->assertSame('222', membershipListPhone($member));
    }
}
